<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

/**
 * ScoringRule Model
 * 
 * Configurable rules for health score calculation.
 * Allows tenants to customize scoring weights and thresholds.
 */
class ScoringRule extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'rule_name',
        'factor_key',
        'factor_name',
        'weight',
        'thresholds',
        'is_active',
    ];

    /**
     * Get factor_name attribute (alias for factor_key).
     */
    public function getFactorNameAttribute(): string
    {
        return $this->attributes['factor_name'] ?? $this->attributes['factor_key'] ?? '';
    }

    /**
     * Set factor_name attribute (updates factor_key).
     */
    public function setFactorNameAttribute($value): void
    {
        $this->attributes['factor_key'] = $value;
        $this->attributes['factor_name'] = $value;
    }

    protected $casts = [
        'weight' => 'integer',
        'is_active' => 'boolean',
        'thresholds' => 'array',
    ];

    /**
     * Scope: Only active rules.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: By factor key.
     */
    public function scopeByFactorKey($query, string $factorKey)
    {
        return $query->where('factor_key', $factorKey);
    }

    /**
     * Get configuration value by key.
     */
    public function getConfig(string $key, mixed $default = null): mixed
    {
        return $this->configuration[$key] ?? $default;
    }
}
