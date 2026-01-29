<?php

namespace App\Services\Tenant;

use App\Models\Tenant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

/**
 * TenantResolver
 * 
 * Resolves the current tenant context.
 * Critical for multi-tenant data isolation.
 */
class TenantResolver
{
    protected ?Tenant $currentTenant = null;
    protected ?int $currentTenantId = null;

    /**
     * Get the current tenant.
     */
    public function getCurrentTenant(): ?Tenant
    {
        if ($this->currentTenant) {
            return $this->currentTenant;
        }

        // Try to get tenant from authenticated user
        if (Auth::check()) {
            $user = Auth::user();
            if ($user && isset($user->tenant_id)) {
                $this->currentTenantId = $user->tenant_id;
                // Use withoutGlobalScope to prevent infinite loop
                $this->currentTenant = Tenant::find($user->tenant_id);
                return $this->currentTenant;
            }
        }

        // Try to get from session (installer flow)
        if (Session::has('tenant_id')) {
            $tenantId = Session::get('tenant_id');
            $this->currentTenant = Tenant::find($tenantId);
            $this->currentTenantId = $tenantId;
            return $this->currentTenant;
        }

        return null;
    }

    /**
     * Get current tenant ID.
     */
    public function getCurrentTenantId(): ?int
    {
        if ($this->currentTenantId) {
            return $this->currentTenantId;
        }

        $tenant = $this->getCurrentTenant();
        return $tenant?->id;
    }

    /**
     * Set current tenant (useful for testing or CLI commands).
     */
    public function setCurrentTenant(Tenant $tenant): void
    {
        $this->currentTenant = $tenant;
        $this->currentTenantId = $tenant->id;
    }

    /**
     * Set current tenant by ID.
     */
    public function setCurrentTenantId(int $tenantId): void
    {
        $this->currentTenantId = $tenantId;
        $this->currentTenant = Tenant::find($tenantId);
    }

    /**
     * Clear current tenant context.
     */
    public function clear(): void
    {
        $this->currentTenant = null;
        $this->currentTenantId = null;
    }

    /**
     * Check if a tenant context is set.
     */
    public function hasTenant(): bool
    {
        return $this->getCurrentTenantId() !== null;
    }
}
