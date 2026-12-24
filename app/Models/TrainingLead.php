<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingLead extends Model
{
    protected $fillable = [
        'lead_code', 'company_name', 'pic_name', 'email', 'phone', 'topic',
        'participant_count', 'preferred_mode', 'location', 'preferred_date',
        'budget_range', 'notes', 'status', 'assigned_to',
    ];

    protected function casts(): array
    {
        return ['preferred_date' => 'date'];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(LeadFollowUp::class)->latest();
    }
}
