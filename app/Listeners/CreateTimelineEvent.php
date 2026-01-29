<?php

namespace App\Listeners;

use App\Models\TimelineEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CreateTimelineEvent implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle($event): void
    {
        // Determine event type and create appropriate timeline entry
        $eventClass = class_basename($event);
        
        match ($eventClass) {
            'ClientCreated' => $this->handleClientCreated($event),
            'ClientStatusChanged' => $this->handleClientStatusChanged($event),
            'CommitmentMissed' => $this->handleCommitmentMissed($event),
            'HealthScoreDropped' => $this->handleHealthScoreDropped($event),
            'AlertTriggered' => $this->handleAlertTriggered($event),
            default => null,
        };
    }

    /**
     * Handle client created event.
     */
    private function handleClientCreated($event): void
    {
        TimelineEvent::create([
            'tenant_id' => $event->client->tenant_id,
            'client_id' => $event->client->id,
            'event_type' => 'client_created',
            'title' => 'Client Added',
            'description' => "Client {$event->client->name} was added to the system",
            'color' => 'green',
            'icon' => 'user-plus',
            'user_id' => auth()->id(),
        ]);
    }

    /**
     * Handle client status changed event.
     */
    private function handleClientStatusChanged($event): void
    {
        $colors = [
            'active' => 'green',
            'at_risk' => 'yellow',
            'churned' => 'red',
            'inactive' => 'gray',
        ];

        TimelineEvent::create([
            'tenant_id' => $event->client->tenant_id,
            'client_id' => $event->client->id,
            'event_type' => 'status_changed',
            'title' => 'Status Changed',
            'description' => "Status changed from {$event->oldStatus} to {$event->newStatus}",
            'color' => $colors[$event->newStatus] ?? 'blue',
            'icon' => 'exchange-alt',
            'user_id' => auth()->id(),
        ]);
    }

    /**
     * Handle commitment missed event.
     */
    private function handleCommitmentMissed($event): void
    {
        TimelineEvent::create([
            'tenant_id' => $event->commitment->tenant_id,
            'client_id' => $event->commitment->client_id,
            'event_type' => 'commitment_missed',
            'title' => 'Commitment Missed',
            'description' => "Missed commitment: {$event->commitment->title}",
            'color' => 'red',
            'icon' => 'exclamation-circle',
        ]);
    }

    /**
     * Handle health score dropped event.
     */
    private function handleHealthScoreDropped($event): void
    {
        TimelineEvent::create([
            'tenant_id' => $event->client->tenant_id,
            'client_id' => $event->client->id,
            'event_type' => 'health_score_dropped',
            'title' => 'Health Score Dropped',
            'description' => "Health score decreased by {$event->dropAmount} points (from {$event->oldScore} to {$event->newScore})",
            'color' => 'red',
            'icon' => 'arrow-down',
        ]);
    }

    /**
     * Handle alert triggered event.
     */
    private function handleAlertTriggered($event): void
    {
        $colors = [
            'critical' => 'red',
            'warning' => 'yellow',
            'info' => 'blue',
        ];

        TimelineEvent::create([
            'tenant_id' => $event->alert->tenant_id,
            'client_id' => $event->alert->client_id,
            'event_type' => 'alert_triggered',
            'title' => 'Alert Generated',
            'description' => $event->alert->message,
            'color' => $colors[$event->alert->severity] ?? 'blue',
            'icon' => 'bell',
        ]);
    }
}
