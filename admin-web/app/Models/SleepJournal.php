<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SleepJournal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sleep_date',
        'sleep_time',
        'wake_time',
        'duration_minutes',
        'quality',
    ];

    protected $casts = [
        'sleep_date' => 'date',
        'sleep_time' => 'datetime:H:i',
        'wake_time' => 'datetime:H:i',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
