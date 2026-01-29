<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ActivityLog Model
 * 
 * Tracks all user actions and system events for audit trail.
 * CODECANYON REQUIREMENT: Mandatory for SaaS applications.
 */
class ActivityLog extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'entity_type',
        'entity_id',
        'action',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Get the user who performed this action.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the polymorphic entity that was acted upon.
     */
    public function entity()
    {
        if (!$this->entity_type || !$this->entity_id) {
            return null;
        }
        
        return app($this->entity_type)->find($this->entity_id);
    }
    
    /**
     * Create activity log entry.
     */
    public static function log(string $action, Model $entity, array $oldValues = null, array $newValues = null, string $description = null): void
    {
        static::create([
            'tenant_id' => $entity->tenant_id ?? auth()->user()?->tenant_id,
            'user_id' => auth()->id(),
            'entity_type' => get_class($entity),
            'entity_id' => $entity->id,
            'action' => $action,
            'description' => $description ?? static::generateDescription($action, $entity),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
    
    /**
     * Generate human-readable description.
     */
    private static function generateDescription(string $action, Model $entity): string
    {
        $entityName = class_basename($entity);
        $name = $entity->name ?? $entity->title ?? "ID {$entity->id}";
        
        return match($action) {
            'created' => "{$entityName} '{$name}' was created",
            'updated' => "{$entityName} '{$name}' was updated",
            'deleted' => "{$entityName} '{$name}' was deleted",
            'logged_in' => "User logged in",
            'logged_out' => "User logged out",
            default => "{$entityName} '{$name}' - {$action}",
        };
    }
}
