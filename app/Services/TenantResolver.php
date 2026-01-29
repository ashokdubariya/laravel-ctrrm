<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class TenantResolver
{
    /**
     * Get the current tenant ID from the authenticated user.
     */
    public function getCurrentTenantId(): ?int
    {
        if (Auth::check()) {
            return Auth::user()->tenant_id;
        }

        return app('current_tenant_id', null);
    }

    /**
     * Check if a model belongs to the current tenant.
     */
    public function belongsToCurrentTenant($model): bool
    {
        if (!property_exists($model, 'tenant_id')) {
            return true;
        }

        return $model->tenant_id === $this->getCurrentTenantId();
    }

    /**
     * Set the current tenant ID.
     */
    public function setCurrentTenantId(int $tenantId): void
    {
        app()->instance('current_tenant_id', $tenantId);
    }

    /**
     * Set the current tenant (alias for setCurrentTenantId).
     * Accepts both tenant ID (int) and Tenant model.
     */
    public function setTenant(int|\App\Models\Tenant $tenant): void
    {
        $tenantId = is_int($tenant) ? $tenant : $tenant->id;
        $this->setCurrentTenantId($tenantId);
    }
}
