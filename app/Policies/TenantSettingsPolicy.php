<?php

namespace App\Policies;

use App\Models\TenantSetting;
use App\Models\User;

class TenantSettingsPolicy
{
    /**
     * Determine if the user can view tenant settings.
     */
    public function view(User $user, TenantSetting $setting): bool
    {
        // User can only view settings for their own tenant
        return $user->tenant_id === $setting->tenant_id;
    }

    /**
     * Determine if the user can update tenant settings.
     */
    public function update(User $user, TenantSetting $setting): bool
    {
        // Must be same tenant
        if ($user->tenant_id !== $setting->tenant_id) {
            return false;
        }

        // Only admins can update tenant settings
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can update scoring rules.
     */
    public function updateScoringRules(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can manage users.
     */
    public function manageUsers(User $user): bool
    {
        return in_array($user->role, ['admin', 'manager']);
    }

    /**
     * Determine if the user can configure AI settings.
     */
    public function configureAI(User $user): bool
    {
        return $user->role === 'admin';
    }
}
