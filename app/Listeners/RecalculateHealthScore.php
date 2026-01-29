<?php

namespace App\Listeners;

use App\Jobs\CalculateHealthScoreJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class RecalculateHealthScore implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle($event): void
    {
        $client = $this->getClientFromEvent($event);

        if ($client) {
            // Dispatch job to recalculate health score
            CalculateHealthScoreJob::dispatch($client);
        }
    }

    /**
     * Extract client from various event types.
     */
    private function getClientFromEvent($event)
    {
        $eventClass = class_basename($event);

        return match ($eventClass) {
            'ClientCreated', 'ClientStatusChanged', 'HealthScoreDropped' => $event->client ?? null,
            'CommitmentMissed' => $event->commitment->client ?? null,
            default => null,
        };
    }
}
