<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsomniaAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'hours_without_sleep',
        'avg_duration_minutes',
        'status_message',
        'is_resolved',
        'alerted_at',
    ];

    protected $casts = [
        'is_resolved' => 'boolean',
        'alerted_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
