<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Interaction Model
 * 
 * Logs all meaningful touchpoints with clients.
 * Used for communication cadence analysis and sentiment tracking.
 */
class Interaction extends Model
{
    use HasFactory, BelongsToTenant, Auditable;

    protected $fillable = [
        'tenant_id',
        'client_id',
        'logged_by',
        'user_id',
        'type',
        'interaction_date',
        'duration_minutes',
        'summary',
        'participants',
        'response_time_hours',
        'sentiment',
        'follow_up_required',
        'commitment_id',
    ];

    protected $casts = [
        'interaction_date' => 'datetime',
        'duration_minutes' => 'integer',
        'participants' => 'array',
        'response_time_hours' => 'decimal:2',
        'follow_up_required' => 'boolean',
    ];

    /**
     * Get the client this interaction belongs to.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the user who logged this interaction.
     */
    public function logger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    /**
     * Alias for logger() to support legacy code.
     */
    public function loggedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    /**
     * Get the commitment linked to this interaction (if any).
     */
    public function commitment(): BelongsTo
    {
        return $this->belongsTo(Commitment::class);
    }

    /**
     * Get sentiment badge color.
     */
    public function getSentimentColorAttribute(): string
    {
        return match($this->sentiment) {
            'positive' => 'green',
            'neutral' => 'gray',
            'negative' => 'red',
            'mixed' => 'yellow',
            default => 'gray',
        };
    }

    /**
     * Get interaction type icon (for UI).
     */
    public function getTypeIconAttribute(): string
    {
        return match($this->type) {
            'meeting' => 'video',
            'phone' => 'phone',
            'email' => 'mail',
            'chat' => 'message-circle',
            'ticket' => 'clipboard',
            'workshop' => 'users',
            default => 'circle',
        };
    }

    /**
     * Check if interaction is recent (within 7 days).
     */
    public function isRecent(): bool
    {
        return $this->interaction_date->isAfter(now()->subDays(7));
    }

    /**
     * Scope: Recent interactions (last X days).
     */
    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('interaction_date', '>=', now()->subDays($days));
    }

    /**
     * Scope: By sentiment.
     */
    public function scopeBySentiment($query, string $sentiment)
    {
        return $query->where('sentiment', $sentiment);
    }

    /**
     * Scope: Requiring follow-up.
     */
    public function scopeRequiringFollowUp($query)
    {
        return $query->where('follow_up_required', true);
    }

    /**
     * Scope: By interaction type.
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }
}
