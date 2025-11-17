<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Lab404\Impersonate\Models\Impersonate;

class User extends Authenticatable
{
    use HasFactory, Notifiable,Impersonate;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Only admins can impersonate
    public function canImpersonate(): bool
    {
        return $this->role === 'admin';
    }

    public function canBeImpersonated(): bool
    {
        return $this->role !== 'admin';
    }
}
