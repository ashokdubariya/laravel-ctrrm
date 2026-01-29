<?php

namespace App\Observers;

use App\Models\Interaction;
use App\Models\TimelineEvent;
use App\Jobs\CalculateHealthScoreJob;

class InteractionObserver
{
    /**
     * Handle the Interaction "created" event.
     */
    public function created(Interaction $interaction): void
    {
        // Update client's last interaction timestamp
        $interaction->client->update([
            'last_interaction_at' => $interaction->interaction_date ?? now(),
        ]);

        TimelineEvent::create([
            'tenant_id' => $interaction->tenant_id,
            'client_id' => $interaction->client_id,
            'user_id' => $interaction->logged_by,
            'event_type' => 'interaction_logged',
            'title' => ucfirst($interaction->type) . ' Interaction',
            'description' => substr($interaction->summary, 0, 100) . (strlen($interaction->summary) > 100 ? '...' : ''),
            'metadata' => [
                'interaction_id' => $interaction->id,
                'type' => $interaction->type,
                'sentiment' => $interaction->sentiment,
            ],
            'icon' => 'comment',
            'color' => match($interaction->sentiment) {
                'positive' => 'green',
                'negative' => 'red',
                'mixed' => 'yellow',
                default => 'blue',
            },
        ]);

        // Trigger health score recalculation
        try {
            CalculateHealthScoreJob::dispatch($interaction->client);
        } catch (\Exception $e) {
            // Log error but don't break the flow
            \Log::warning('Failed to dispatch health score job: ' . $e->getMessage());
        }
    }

    /**
     * Handle the Interaction "updated" event.
     */
    public function updated(Interaction $interaction): void
    {
        // Update last interaction timestamp if interaction date changed
        if ($interaction->isDirty('interaction_date')) {
            $interaction->client->update([
                'last_interaction_at' => $interaction->interaction_date ?? now(),
            ]);
        }
        
        // If sentiment changed, recalculate health score
        if ($interaction->isDirty('sentiment') || $interaction->isDirty('response_time_hours')) {
            try {
                CalculateHealthScoreJob::dispatch($interaction->client);
            } catch (\Exception $e) {
                // Log error but don't break the flow
                \Log::warning('Failed to dispatch health score job: ' . $e->getMessage());
            }
        }
    }
}
