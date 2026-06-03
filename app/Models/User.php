<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasUuids, HasRoles;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'phone',
        'email',
        'google_id',
        'name',
        'password_hash',
        'auth_provider',
        'phone_verified',
        'email_verified',
        'country_code',
        'language',
        'notification_preferences',
        'last_login',
    ];

    /**
     * Hidden fields (never returned in API)
     */
    protected $hidden = [
        'password_hash',
        'remember_token',
        'email_verified_at',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'phone_verified' => 'boolean',
        'email_verified' => 'boolean',
        'notification_preferences' => 'array',
        'last_login' => 'datetime',
    ];

    /**
     * Format all dates for API responses
     */
    protected function serializeDate(\DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    /**
     * Auth password field (for Laravel authentication)
     */
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    /**
     * Relationships
     */
    public function farms()
    {
        return $this->hasMany(Farm::class);
    }
}