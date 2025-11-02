<?php

namespace App\Models;

use App\Observers\TicketObserver;
use Carbon\CarbonInterval;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Parallax\FilamentComments\Models\Traits\HasFilamentComments;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[ObservedBy(TicketObserver::class)]
class Ticket extends Model implements HasMedia, Sortable
{
    use HasFactory, SoftDeletes, InteractsWithMedia, SortableTrait,HasFilamentComments;

    protected $fillable = [
        'name',
        'content',
        'owner_id',
        'responsible_id',
        'status_id',
        'project_id',
        'code',
        'order',
        'type_id',
        'priority_id',
        'estimation',
    ];

    public array $sortable = [
        'order_column_name' => 'order',
        'sort_when_creating' => true,
    ];

    public static function ignoreTimestampes($should = true): void
    {
        if ($should) {
            static::$ignoreTimestampsOn = array_values(array_merge(static::$ignoreTimestampsOn, [static::class]));
        } else {
            static::$ignoreTimestampsOn = array_values(array_diff(static::$ignoreTimestampsOn, [static::class]));
        }
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function (Ticket $item) {
            // Получение проекта и связанного первого Board
            $project = Project::find($item->project_id);

                $sequenceName = 'ticket_sequence_' . $project->id;

                // Проверка, существует ли последовательность, и создание, если она отсутствует
                $sequenceExists = DB::select("SELECT EXISTS (SELECT 1 FROM pg_class WHERE relkind = 'S' AND relname = ?) AS exists", [$sequenceName])[0]->exists;

                if (!$sequenceExists) {
                    DB::statement("CREATE SEQUENCE $sequenceName START WITH 1 INCREMENT BY 1");
                }

                // Получение следующего значения из последовательности
                $sequence = DB::select("SELECT nextval('$sequenceName') as seq")[0]->seq;

                // Установка кода для тикета с учетом префиксов проекта и board
                $item->code = $project->ticket_prefix .  '-' . $sequence;
        });

        static::updating(function (Ticket $item) {
            $old = Ticket::query()->where('id', $item->id)->withTrashed()->first();

            if(is_null($old)){
                return;
            }
            // Ticket activity based on status
            $oldStatus = $old->status_id;
            if ($oldStatus != $item->status_id) {
                $ticket = TicketActivity::create([
                    'ticket_id' => $item->id,
                    'old_status_id' => $oldStatus,
                    'new_status_id' => $item->status_id,
                    'user_id' => auth()->user()->id
                ]);
//                    foreach ($item->watchers as $user) {
//                        $user->notify(new TicketStatusUpdated($item));
//                    }
            }
        });

        static::deleting(function (Ticket $item) {
            $item->media()->delete();
        });
    }


    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id', 'id');
    }

    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_id', 'id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(TicketStatus::class, 'status_id', 'id')->withTrashed();
    }

    public function statusWithoutTrash(): BelongsTo
    {
        return $this->belongsTo(TicketStatus::class, 'status_id', 'id')->whereNull('deleted_at');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id', 'id')->withTrashed();
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(TicketType::class, 'type_id', 'id')->withTrashed();
    }

    public function priority(): BelongsTo
    {
        return $this->belongsTo(TicketPriority::class, 'priority_id', 'id')->withTrashed();
    }

    public function activities(): HasMany
    {
        return $this->hasMany(TicketActivity::class, 'ticket_id', 'id');
    }
    public function subscribers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'ticket_subscribers', 'ticket_id', 'user_id');
    }

    public function hours(): HasMany
    {
        return $this->hasMany(TicketHour::class, 'ticket_id', 'id');
    }

    public function view()
    {
        return redirect()->route('view-ticket', ['ticket' => $this->id]);
    }

    public function totalLoggedHours(): Attribute
    {
        return new Attribute(
            get: function () {
                $seconds = $this->hours->sum('value') * 3600;
                return CarbonInterval::seconds($seconds)->cascade()->forHumans();
            }
        );
    }

    public function totalLoggedSeconds(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->hours->sum('value') * 3600;
            }
        );
    }

    public function totalLoggedInHours(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->hours->sum('value');
            }
        );
    }

    public function estimationForHumans(): Attribute
    {
        return new Attribute(
            get: function () {
                return CarbonInterval::seconds($this->estimationInSeconds)->cascade()->forHumans();
            }
        );
    }

    public function estimationInSeconds(): Attribute
    {
        return new Attribute(
            get: function () {
                if (!$this->estimation) {
                    return null;
                }
                return $this->estimation * 3600;
            }
        );
    }

    public function estimationProgress(): Attribute
    {
        return new Attribute(
            get: function () {
                return (($this->totalLoggedSeconds ?? 0) / ($this->estimationInSeconds ?? 1)) * 100;
            }
        );
    }

    public function completudePercentage(): Attribute
    {
        return new Attribute(
            get: fn() => $this->estimationProgress
        );
    }

    public function registerMediaConversions(\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(300)
            ->height(300)
            ->sharpen(10);
    }


}
