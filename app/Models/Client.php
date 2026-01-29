<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Client Model
 * 
 * Represents a client relationship that is being monitored for health/risk.
 * Core entity in the system.
 */
class Client extends Model
{
    use HasFactory, BelongsToTenant, Auditable;

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'tier',
        'company_name',
        'primary_contact_name',
        // REMOVED: 'primary_contact_email' (duplicate of email)
        'primary_contact_phone',
        'owner_id',
        'engagement_type',
        'relationship_start_date',
        'contract_value',
        'industry',
        'status',
        'health_score',
        'current_health_score',  // ADDED for accurate tracking
        // REMOVED: 'last_interaction_date' (duplicate of last_interaction_at)
        'last_interaction_at',
        'notes',
        // REMOVED: 'custom_fields' (never implemented)
    ];

    protected $casts = [
        'relationship_start_date' => 'date',
        // REMOVED: 'last_interaction_date' (field removed)
        'last_interaction_at' => 'datetime',
        'contract_value' => 'decimal:2',
        'health_score' => 'integer',
        'current_health_score' => 'integer',
        // REMOVED: 'custom_fields' (field removed)
    ];

    /**
     * Get the owner (user) of this client.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get all commitments for this client.
     */
    public function commitments(): HasMany
    {
        return $this->hasMany(Commitment::class);
    }

    /**
     * Get all interactions for this client.
     */
    public function interactions(): HasMany
    {
        return $this->hasMany(Interaction::class);
    }

    /**
     * Get all alerts for this client.
     */
    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    /**
     * Get health score history for this client.
     */
    public function healthScoreHistory(): HasMany
    {
        return $this->hasMany(HealthScoreHistory::class);
    }

    /**
     * Get timeline events for this client.
     */
    public function timelineEvents(): HasMany
    {
        return $this->hasMany(TimelineEvent::class);
    }

    /**
     * Get health status based on score.
     */
    public function getHealthStatusAttribute(): string
    {
        return match(true) {
            $this->health_score >= 80 => 'healthy',
            $this->health_score >= 60 => 'warning',
            $this->health_score >= 40 => 'high_risk',
            default => 'critical',
        };
    }

    /**
     * Accessor for 'company' (maps to company_name).
     */
    public function getCompanyAttribute(): ?string
    {
        return $this->company_name;
    }

    /**
     * Accessor for 'email' (maps to primary_contact_email or email column).
     */
    public function getEmailAttribute(): ?string
    {
        return $this->attributes['email'] ?? $this->primary_contact_email;
    }

    /**
     * Accessor for 'phone' (maps to primary_contact_phone).
     */
    public function getPhoneAttribute(): ?string
    {
        return $this->primary_contact_phone;
    }

    /**
     * Get health status color for UI.
     */
    public function getHealthColorAttribute(): string
    {
        return match($this->health_status) {
            'healthy' => 'green',
            'warning' => 'yellow',
            'high_risk' => 'orange',
            'critical' => 'red',
            default => 'gray',
        };
    }

    /**
     * Check if client is at risk.
     */
    public function isAtRisk(): bool
    {
        return in_array($this->status, ['at_risk', 'churned']) || 
               $this->health_score < 60;
    }

    /**
     * Get days since last interaction.
     */
    public function getDaysSinceLastInteractionAttribute(): ?int
    {
        if (!$this->last_interaction_date) {
            return null;
        }

        return now()->diffInDays($this->last_interaction_date);
    }

    /**
     * Get commitment success rate for this client.
     */
    public function getCommitmentSuccessRateAttribute(): float
    {
        $total = $this->commitments()
            ->whereIn('status', ['completed_on_time', 'completed_late', 'missed'])
            ->count();

        if ($total === 0) {
            return 100.0;
        }

        $successful = $this->commitments()
            ->where('status', 'completed_on_time')
            ->count();

        return round(($successful / $total) * 100, 2);
    }

    /**
     * Scope: Only active clients.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope: Only at-risk clients.
     */
    public function scopeAtRisk($query)
    {
        return $query->where(function($q) {
            $q->where('status', 'at_risk')
              ->orWhere('health_score', '<', 60);
        });
    }

    /**
     * Scope: Clients by health status.
     */
    public function scopeByHealthStatus($query, string $status)
    {
        $ranges = [
            'healthy' => [80, 100],
            'warning' => [60, 79],
            'high_risk' => [40, 59],
            'critical' => [0, 39],
        ];

        if (!isset($ranges[$status])) {
            return $query;
        }

        [$min, $max] = $ranges[$status];
        return $query->whereBetween('health_score', [$min, $max]);
    }
}
