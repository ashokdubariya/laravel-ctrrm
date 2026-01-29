<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

/**
 * Commitment Model
 * 
 * Tracks promises and deliverables - the core trust-building mechanism.
 * Critical for relationship health scoring.
 */
class Commitment extends Model
{
    use HasFactory, BelongsToTenant, Auditable;

    protected $fillable = [
        'tenant_id',
        'client_id',
        'owner_id',
        'title',
        'description',
        'commitment_type',
        'priority',
        'due_date',
        'completed_at',
        'completed_by',      // ADDED
        'status',
        'impact_level',
        'delay_days',
        'tags',
        'created_by',
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime',
        'delay_days' => 'integer',
        'tags' => 'array',
    ];

    /**
     * Get the client this commitment belongs to.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the owner (user) responsible for this commitment.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get the user who created this commitment.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    /**
     * Get the user who completed this commitment.
     */
    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    /**
     * Get interactions linked to this commitment.
     */
    public function interactions(): HasMany
    {
        return $this->hasMany(Interaction::class);
    }

    /**
     * Check if commitment is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->status === 'pending' && 
               $this->due_date->isPast();
    }

    /**
     * Check if commitment is due soon (within 3 days).
     */
    public function isDueSoon(): bool
    {
        return $this->status === 'pending' && 
               $this->due_date->isFuture() &&
               $this->due_date->diffInDays(now()) <= 3;
    }

    /**
     * Get days until due (negative if overdue).
     */
    public function getDaysUntilDueAttribute(): int
    {
        return now()->diffInDays($this->due_date, false);
    }

    /**
     * Mark commitment as completed.
     */
    public function markCompleted(): void
    {
        $completedAt = now();
        $delayDays = $this->due_date->diffInDays($completedAt, false);
        
        $this->update([
            'completed_at' => $completedAt,
            'status' => $delayDays <= 0 ? 'completed_on_time' : 'completed_late',
            'delay_days' => max(0, $delayDays),
        ]);
    }

    /**
     * Mark commitment as missed.
     */
    public function markMissed(): void
    {
        $this->update([
            'status' => 'missed',
            'delay_days' => now()->diffInDays($this->due_date),
        ]);
    }

    /**
     * Get status badge color.
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'completed_on_time' => 'green',
            'completed_late' => 'yellow',
            'missed' => 'red',
            'cancelled' => 'gray',
            'in_progress' => 'blue',
            default => 'gray',
        };
    }

    /**
     * Get impact level badge color.
     */
    public function getImpactColorAttribute(): string
    {
        return match($this->impact_level) {
            'high' => 'red',
            'medium' => 'yellow',
            'low' => 'green',
            default => 'gray',
        };
    }

    /**
     * Scope: Only pending commitments.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: Overdue commitments.
     */
    public function scopeOverdue($query)
    {
        return $query->where('status', 'pending')
                    ->where('due_date', '<', now());
    }

    /**
     * Scope: Due soon (within X days).
     */
    public function scopeDueSoon($query, int $days = 3)
    {
        return $query->where('status', 'pending')
                    ->whereBetween('due_date', [now(), now()->addDays($days)]);
    }

    /**
     * Scope: High impact commitments.
     */
    public function scopeHighImpact($query)
    {
        return $query->where('impact_level', 'high');
    }

    /**
     * Scope: Completed commitments.
     */
    public function scopeCompleted($query)
    {
        return $query->whereIn('status', ['completed_on_time', 'completed_late']);
    }

    /**
     * Scope: Missed commitments.
     */
    public function scopeMissed($query)
    {
        return $query->where('status', 'missed');
    }
}
