<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingMethod extends Model
{
    protected $fillable = ['code', 'name', 'badge_color', 'description'];

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }
}
