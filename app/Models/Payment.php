<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'method', 'reference_number', 'bank_name', 'account_name',
        'amount', 'proof_path', 'status', 'verified_by', 'verified_at',
        'rejection_reason', 'gateway_payload',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'gateway_payload' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
