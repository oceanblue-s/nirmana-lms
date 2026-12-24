<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = ['name', 'industry', 'npwp', 'pic_name', 'pic_email', 'pic_phone', 'address'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function groupBookings(): HasMany
    {
        return $this->hasMany(GroupBooking::class);
    }
}
