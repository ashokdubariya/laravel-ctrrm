<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * User Model
 * 
 * Represents team members within a tenant.
 * Supports role-based access control.
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'phone',
        'timezone',
        'status',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get clients owned by this user.
     */
    public function clients(): HasMany
    {
        return $this->hasMany(Client::class, 'owner_id');
    }

    /**
     * Get commitments owned by this user.
     */
    public function commitments(): HasMany
    {
        return $this->hasMany(Commitment::class, 'owner_id');
    }

    /**
     * Get interactions logged by this user.
     */
    public function interactions(): HasMany
    {
        return $this->hasMany(Interaction::class, 'logged_by');
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is manager.
     */
    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    /**
     * Check if user can manage tenant settings.
     */
    public function canManageTenantSettings(): bool
    {
        return $this->isAdmin();
    }

    /**
     * Check if user can view all clients.
     */
    public function canViewAllClients(): bool
    {
        return in_array($this->role, ['admin', 'manager']);
    }
}
