<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class AdminUser extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'role', 'is_active', 'last_login_at'];

    protected $attributes = ['role' => 'admin'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /** "Admin" / "Editor" / "Sales" for lists. */
    public function getRoleLabelAttribute(): string
    {
        return \App\Support\Roles::label($this->role);
    }

    public function isAdmin(): bool
    {
        return ($this->role ?: 'admin') === 'admin';
    }
}
