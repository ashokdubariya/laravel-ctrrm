<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Alert Model
 * 
 * Early warning system for relationship risks.
 * Tracks triggered alerts and their resolution.
 */
class Alert extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'client_id',
        'alert_type',
        'severity',
        'title',
        'message',
        'acknowledged_at',
        'acknowledged_by',
        'metadata',
        'is_read',
        'action_url',
        'related_type',
        'related_id',
        'expires_at',
    ];

    protected $casts = [
        'acknowledged_at' => 'datetime',
        'metadata' => 'array',
        'expires_at' => 'datetime',
    ];

    /**
     * Get the client this alert belongs to.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the user who acknowledged this alert.
     */
    public function acknowledger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }
    
    /**
     * Get severity badge color.
     */
    public function getSeverityColorAttribute(): string
    {
        return match($this->severity) {
            'critical' => 'red',
            'warning' => 'yellow',
            'info' => 'blue',
            default => 'gray',
        };
    }
    
    /**
     * Get type attribute (alias for alert_type).
     */
    public function getTypeAttribute(): ?string
    {
        return $this->alert_type;
    }
    
    /**
     * Set type attribute (alias for alert_type).
     */
    public function setTypeAttribute($value): void
    {
        $this->attributes['alert_type'] = $value;
    }
    
    /**
     * Get acknowledged attribute (alias for is_read).
     */
    public function getAcknowledgedAttribute(): bool
    {
        return (bool) $this->is_read;
    }
    
    /**
     * Set acknowledged attribute (alias for is_read).
     */
    public function setAcknowledgedAttribute($value): void
    {
        $this->attributes['is_read'] = (bool) $value;
    }

    /**
     * Mark alert as acknowledged.
     */
    public function acknowledge(int $userId): void
    {
        $this->update([
            'acknowledged' => true, // Will map to is_read via mutator
            'acknowledged_at' => now(),
            'acknowledged_by' => $userId,
        ]);
    }
    
    /**
     * Scope: Critical alerts.
     */
    public function scopeCritical($query)
    {
        return $query->where('severity', 'critical');
    }

    /**
     * Scope: Recent alerts (last X days).
     */
    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}
