<?php

namespace App\Policies;

use App\Models\Alert;
use App\Models\User;

class AlertPolicy
{
    /**
     * Determine if the user can view any alerts.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can view the alert.
     */
    public function view(User $user, Alert $alert): bool
    {
        return $user->tenant_id === $alert->tenant_id;
    }

    /**
     * Determine if the user can acknowledge the alert.
     */
    public function acknowledge(User $user, Alert $alert): bool
    {
        // Must be same tenant
        if ($user->tenant_id !== $alert->tenant_id) {
            return false;
        }

        // Alert assigned to user, or user is admin/manager
        return $alert->assigned_to_id === $user->id 
            || in_array($user->role, ['admin', 'manager']);
    }

    /**
     * Determine if the user can dismiss the alert.
     */
    public function dismiss(User $user, Alert $alert): bool
    {
        // Must be same tenant
        if ($user->tenant_id !== $alert->tenant_id) {
            return false;
        }

        // Only admins and managers can dismiss alerts
        return in_array($user->role, ['admin', 'manager']);
    }

    /**
     * Determine if the user can delete the alert.
     */
    public function delete(User $user, Alert $alert): bool
    {
        return $user->role === 'admin' && $user->tenant_id === $alert->tenant_id;
    }
}
