<?php

namespace App\Policies;

use App\Models\Commitment;
use App\Models\User;

class CommitmentPolicy
{
    /**
     * Determine if the user can view any commitments.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can view the commitment.
     */
    public function view(User $user, Commitment $commitment): bool
    {
        return $user->tenant_id === $commitment->tenant_id;
    }

    /**
     * Determine if the user can create commitments.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'manager', 'member']);
    }

    /**
     * Determine if the user can update the commitment.
     */
    public function update(User $user, Commitment $commitment): bool
    {
        // Must be same tenant
        if ($user->tenant_id !== $commitment->tenant_id) {
            return false;
        }

        // Admins and managers can update any commitment
        if (in_array($user->role, ['admin', 'manager'])) {
            return true;
        }

        // Members can update commitments for clients assigned to them
        return $commitment->client->assigned_to_id === $user->id;
    }

    /**
     * Determine if the user can delete the commitment.
     */
    public function delete(User $user, Commitment $commitment): bool
    {
        // Must be same tenant
        if ($user->tenant_id !== $commitment->tenant_id) {
            return false;
        }

        // Admins and managers can delete commitments
        return in_array($user->role, ['admin', 'manager']);
    }

    /**
     * Determine if the user can mark commitment as completed.
     */
    public function complete(User $user, Commitment $commitment): bool
    {
        return $this->update($user, $commitment);
    }

    /**
     * Determine if the user can mark commitment as missed.
     */
    public function markMissed(User $user, Commitment $commitment): bool
    {
        return in_array($user->role, ['admin', 'manager']);
    }
}
