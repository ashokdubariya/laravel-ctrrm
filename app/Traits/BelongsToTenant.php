<?php

namespace App\Traits;

use App\Models\Tenant;
use App\Services\Tenant\TenantResolver;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Trait BelongsToTenant
 * 
 * Automatically scopes queries to current tenant and sets tenant_id on creation.
 * Applied to all models that belong to a tenant.
 */
trait BelongsToTenant
{
    /**
     * Boot the trait.
     * Adds global scope for tenant isolation and auto-sets tenant_id on creation.
     */
    protected static function bootBelongsToTenant(): void
    {
        // Automatically set tenant_id when creating new records
        static::creating(function ($model) {
            if (!$model->tenant_id) {
                $tenantId = app(TenantResolver::class)->getCurrentTenantId();
                if ($tenantId) {
                    $model->tenant_id = $tenantId;
                }
            }
        });

        // Add global scope to filter by tenant_id (skip for User model to prevent infinite loop)
        static::addGlobalScope('tenant', function (Builder $builder) {
            // Skip tenant scoping for User model to prevent infinite loop during authentication
            if ($builder->getModel() instanceof \App\Models\User) {
                return;
            }
            
            $tenantId = app(TenantResolver::class)->getCurrentTenantId();
            
            if ($tenantId) {
                $builder->where($builder->getModel()->getTable() . '.tenant_id', $tenantId);
            }
        });
    }

    /**
     * Get the tenant that owns the model.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Scope query to specific tenant.
     */
    public function scopeForTenant(Builder $query, int $tenantId): Builder
    {
        return $query->where('tenant_id', $tenantId);
    }
}
