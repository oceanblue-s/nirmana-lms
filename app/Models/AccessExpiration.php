<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessExpiration extends Model
{
    protected $fillable = ['enrollment_id', 'expires_at', 'reason', 'is_extended'];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'is_extended' => 'boolean',
        ];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}
