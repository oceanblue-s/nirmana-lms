<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadFollowUp extends Model
{
    protected $fillable = ['training_lead_id', 'user_id', 'channel', 'status_after', 'summary', 'next_follow_up_at'];

    protected function casts(): array
    {
        return ['next_follow_up_at' => 'datetime'];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(TrainingLead::class, 'training_lead_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
