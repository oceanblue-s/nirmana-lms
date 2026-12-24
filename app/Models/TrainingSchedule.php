<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingSchedule extends Model
{
    protected $fillable = [
        'program_id', 'trainer_id', 'batch_name', 'mode', 'start_at', 'end_at',
        'location', 'meeting_url', 'quota', 'enrolled_count', 'price_override', 'status',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function getRemainingQuotaAttribute(): int
    {
        return max(0, $this->quota - $this->enrolled_count);
    }

    public function getEffectivePriceAttribute(): int
    {
        return $this->price_override ?? $this->program->price;
    }
}
