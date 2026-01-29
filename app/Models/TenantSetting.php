<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * TenantSetting Model
 * 
 * Stores per-tenant configuration values.
 * FIXED: Corrected fillable fields to match migration schema.
 */
class TenantSetting extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'key',           // FIXED: was 'setting_key'
        'value',         // FIXED: was 'setting_value'
        'type',          // ADDED: missing field
        'description',   // ADDED: missing field
    ];

    protected $casts = [
        // Removed automatic array casting - let 'type' field dictate this
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
    
    /**
     * Get the value cast to the appropriate type.
     */
    public function getTypedValueAttribute()
    {
        return match($this->type) {
            'boolean' => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $this->value,
            'float' => (float) $this->value,
            'array', 'json' => json_decode($this->value, true),
            default => $this->value,
        };
    }
}
