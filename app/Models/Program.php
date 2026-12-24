<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    protected $fillable = [
        'category_id', 'training_method_id', 'trainer_id', 'title', 'slug', 'subtitle',
        'level', 'summary', 'description', 'learning_outcomes', 'thumbnail_url',
        'preview_video_url', 'price', 'corporate_price', 'duration_hours',
        'access_duration_days', 'passing_score', 'max_quiz_attempts',
        'quiz_cooldown_minutes', 'sequential_access', 'require_certificate_approval',
        'is_featured', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'learning_outcomes' => 'array',
            'sequential_access' => 'boolean',
            'require_certificate_approval' => 'boolean',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function trainingMethod(): BelongsTo
    {
        return $this->belongsTo(TrainingMethod::class);
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class)->orderBy('sort_order');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(TrainingSchedule::class)->orderBy('start_at');
    }

    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(Program::class, 'program_prerequisites', 'program_id', 'prerequisite_program_id');
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function totalLessonsCount(): int
    {
        return $this->modules->sum(fn ($m) => $m->lessons->count());
    }
}
