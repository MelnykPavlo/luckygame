<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'username',
        'phone',
        'token',
        'link_expires_at',
        'is_link_active'
    ];

    public function luckyHistories(): HasMany
    {
        return $this->hasMany(LuckyHistory::class);
    }
}
