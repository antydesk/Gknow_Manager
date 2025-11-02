<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'color',
        'start_date',
        'end_date',
        'location',
    ];

    // Getter for start_date
    public function getStartDateAttribute($value)
    {
        return Carbon::parse($value);
    }

    // Getter for end_date
    public function getEndDateAttribute($value)
    {
        return Carbon::parse($value);
    }

    // Определяем связь с пользователями через промежуточную таблицу event_users
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'event_users', 'event_id', 'user_id');
    }

}

