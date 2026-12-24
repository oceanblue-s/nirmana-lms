<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingParticipant extends Model
{
    protected $fillable = ['group_booking_id', 'user_id', 'name', 'email', 'phone', 'division', 'is_enrolled'];

    protected function casts(): array
    {
        return ['is_enrolled' => 'boolean'];
    }

    public function groupBooking(): BelongsTo
    {
        return $this->belongsTo(GroupBooking::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
