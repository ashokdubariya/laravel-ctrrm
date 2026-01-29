<?php

namespace App\Observers;

use App\Models\Commitment;
use App\Models\TimelineEvent;
use App\Jobs\CalculateHealthScoreJob;

class CommitmentObserver
{
    /**
     * Handle the Commitment "created" event.
     */
    public function created(Commitment $commitment): void
    {
        TimelineEvent::create([
            'tenant_id' => $commitment->tenant_id,
            'client_id' => $commitment->client_id,
            'user_id' => $commitment->created_by,
            'event_type' => 'commitment_created',
            'title' => 'New Commitment Created',
            'description' => "Commitment '{$commitment->title}' was created, due on {$commitment->due_date->format('M d, Y')}",
            'metadata' => [
                'commitment_id' => $commitment->id,
                'impact_level' => $commitment->impact_level,
            ],
            'icon' => 'handshake',
            'color' => 'blue',
        ]);
    }

    /**
     * Handle the Commitment "updated" event.
     */
    public function updated(Commitment $commitment): void
    {
        // If status changed to completed or missed, recalculate health score
        if ($commitment->isDirty('status')) {
            $oldStatus = $commitment->getOriginal('status');
            $newStatus = $commitment->status;

            if (in_array($newStatus, ['completed_on_time', 'completed_late', 'missed'])) {
                // Dispatch health score job (will use sync queue during installation)
                try {
                    CalculateHealthScoreJob::dispatch($commitment->client);
                } catch (\Exception $e) {
                    // Log error but don't break the flow
                    \Log::warning('Failed to dispatch health score job: ' . $e->getMessage());
                }
                
                $eventType = $newStatus === 'missed' ? 'commitment_missed' : 'commitment_completed';
                $color = $newStatus === 'missed' ? 'red' : ($newStatus === 'completed_on_time' ? 'green' : 'yellow');
                
                TimelineEvent::create([
                    'tenant_id' => $commitment->tenant_id,
                    'client_id' => $commitment->client_id,
                    'user_id' => auth()->id(),
                    'event_type' => $eventType,
                    'title' => ucwords(str_replace('_', ' ', $newStatus)),
                    'description' => "Commitment '{$commitment->title}' was marked as {$newStatus}",
                    'metadata' => [
                        'commitment_id' => $commitment->id,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus,
                    ],
                    'icon' => $newStatus === 'missed' ? 'times-circle' : 'check-circle',
                    'color' => $color,
                ]);
            }
        }
    }

    /**
     * Handle the Commitment "deleted" event.
     */
    public function deleted(Commitment $commitment): void
    {
        TimelineEvent::create([
            'tenant_id' => $commitment->tenant_id,
            'client_id' => $commitment->client_id,
            'user_id' => auth()->id(),
            'event_type' => 'commitment_deleted',
            'title' => 'Commitment Deleted',
            'description' => "Commitment '{$commitment->title}' was deleted",
            'metadata' => [
                'commitment_title' => $commitment->title,
            ],
            'icon' => 'trash',
            'color' => 'gray',
        ]);
    }
}
