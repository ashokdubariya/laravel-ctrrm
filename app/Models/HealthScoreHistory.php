<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * HealthScoreHistory Model
 * 
 * Tracks health score changes over time for trending analysis.
 */
class HealthScoreHistory extends Model
{
    use BelongsToTenant;

    protected $table = 'health_score_history';

    protected $fillable = [
        'tenant_id',
        'client_id',
        'score',
        'previous_score',
        'factors',
        'calculated_by',
        'notes',
    ];

    protected $casts = [
        'score' => 'integer',
        'previous_score' => 'integer',
        'factors' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get score change from previous.
     */
    public function getScoreChangeAttribute(): int
    {
        if ($this->previous_score === null) {
            return 0;
        }

        return $this->score - $this->previous_score;
    }

    /**
     * Check if score improved.
     */
    public function improved(): bool
    {
        return $this->score_change > 0;
    }

    /**
     * Check if score declined.
     */
    public function declined(): bool
    {
        return $this->score_change < 0;
    }
}
