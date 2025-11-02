<?php

namespace App\Models;

use App\Observers\EventUserObserver;
use App\Observers\ProjectUserObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy(EventUserObserver::class)]
class EventUser extends Model
{
    use HasFactory;

    protected $table = 'event_users';

    protected $fillable = [
        'user_id', 'event_id'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }
}
