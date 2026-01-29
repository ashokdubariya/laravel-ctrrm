<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * TimelineEvent Model
 * 
 * Unified timeline for all client-related events.
 */
class TimelineEvent extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'client_id',
        'event_type',
        'event_title',
        'event_description',
        'event_data',
        'event_date',
        'created_by',
    ];

    protected $casts = [
        'event_data' => 'array',
        'event_date' => 'datetime',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope: Order by event date descending.
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('event_date', 'desc');
    }

    /**
     * Scope: By event type.
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('event_type', $type);
    }
}
