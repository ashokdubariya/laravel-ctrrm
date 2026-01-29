<?php

namespace App\Policies;

use App\Models\Interaction;
use App\Models\User;

class InteractionPolicy
{
    /**
     * Determine if the user can view any interactions.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can view the interaction.
     */
    public function view(User $user, Interaction $interaction): bool
    {
        return $user->tenant_id === $interaction->tenant_id;
    }

    /**
     * Determine if the user can create interactions.
     */
    public function create(User $user): bool
    {
        return true; // All users can log interactions
    }

    /**
     * Determine if the user can update the interaction.
     */
    public function update(User $user, Interaction $interaction): bool
    {
        // Must be same tenant
        if ($user->tenant_id !== $interaction->tenant_id) {
            return false;
        }

        // Admins and managers can update any interaction
        if (in_array($user->role, ['admin', 'manager'])) {
            return true;
        }

        // Users can update their own interactions
        return $interaction->user_id === $user->id;
    }

    /**
     * Determine if the user can delete the interaction.
     */
    public function delete(User $user, Interaction $interaction): bool
    {
        // Must be same tenant
        if ($user->tenant_id !== $interaction->tenant_id) {
            return false;
        }

        // Admins can delete any interaction
        if ($user->role === 'admin') {
            return true;
        }

        // Managers can delete interactions
        if ($user->role === 'manager') {
            return true;
        }

        // Users can delete their own recent interactions (within 24 hours)
        return $interaction->user_id === $user->id 
            && $interaction->created_at->diffInHours(now()) < 24;
    }
}
