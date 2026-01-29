<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    /**
     * Determine if the user can view any clients.
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view clients in their tenant
    }

    /**
     * Determine if the user can view the client.
     */
    public function view(User $user, Client $client): bool
    {
        // User can only view clients from their own tenant
        return $user->tenant_id === $client->tenant_id;
    }

    /**
     * Determine if the user can create clients.
     */
    public function create(User $user): bool
    {
        // Admins and managers can create clients
        return in_array($user->role, ['admin', 'manager']);
    }

    /**
     * Determine if the user can update the client.
     */
    public function update(User $user, Client $client): bool
    {
        // Must be same tenant
        if ($user->tenant_id !== $client->tenant_id) {
            return false;
        }

        // Admins and managers can update any client
        if (in_array($user->role, ['admin', 'manager'])) {
            return true;
        }

        // Members can only update clients assigned to them
        return $client->assigned_to_id === $user->id;
    }

    /**
     * Determine if the user can delete the client.
     */
    public function delete(User $user, Client $client): bool
    {
        // Must be same tenant
        if ($user->tenant_id !== $client->tenant_id) {
            return false;
        }

        // Only admins can delete clients
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can restore the client.
     */
    public function restore(User $user, Client $client): bool
    {
        return $user->role === 'admin' && $user->tenant_id === $client->tenant_id;
    }

    /**
     * Determine if the user can permanently delete the client.
     */
    public function forceDelete(User $user, Client $client): bool
    {
        return $user->role === 'admin' && $user->tenant_id === $client->tenant_id;
    }
}
