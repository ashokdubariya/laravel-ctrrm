<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogAuditEvent implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle($event): void
    {
        $eventClass = class_basename($event);
        
        // Only log specific events for compliance
        if (!$this->shouldLog($eventClass)) {
            return;
        }

        $this->createAuditLog($event, $eventClass);
    }

    /**
     * Determine if event should be logged.
     */
    private function shouldLog(string $eventClass): bool
    {
        return in_array($eventClass, [
            'ClientCreated',
            'ClientStatusChanged',
            'CommitmentMissed',
            'HealthScoreDropped',
            'AlertTriggered',
        ]);
    }

    /**
     * Create audit log entry.
     */
    private function createAuditLog($event, string $eventClass): void
    {
        $data = $this->extractEventData($event, $eventClass);

        ActivityLog::create([
            'tenant_id' => $data['tenant_id'],
            'user_id' => auth()->id(),
            'action' => $this->mapEventToAction($eventClass),
            'entity_type' => $data['entity_type'],
            'entity_id' => $data['entity_id'],
            'description' => $this->generateDescription($eventClass, $data),
            'old_values' => $data['old_values'] ?? null,
            'new_values' => $data['new_values'] ?? null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Generate human-readable description.
     */
    private function generateDescription(string $eventClass, array $data): string
    {
        $entityName = class_basename($data['entity_type'] ?? '');
        
        return match ($eventClass) {
            'ClientCreated' => "Client was created",
            'ClientStatusChanged' => "Client status changed",
            'CommitmentMissed' => "Commitment was missed",
            'HealthScoreDropped' => "Health score dropped",
            'AlertTriggered' => "Alert was triggered",
            default => "{$eventClass} occurred",
        };
    }

    /**
     * Extract relevant data from event.
     */
    private function extractEventData($event, string $eventClass): array
    {
        return match ($eventClass) {
            'ClientCreated' => [
                'tenant_id' => $event->client->tenant_id,
                'entity_type' => 'App\Models\Client',
                'entity_id' => $event->client->id,
                'new_values' => $event->client->toArray(),
            ],
            'ClientStatusChanged' => [
                'tenant_id' => $event->client->tenant_id,
                'entity_type' => 'App\Models\Client',
                'entity_id' => $event->client->id,
                'old_values' => ['status' => $event->oldStatus],
                'new_values' => ['status' => $event->newStatus],
            ],
            'CommitmentMissed' => [
                'tenant_id' => $event->commitment->tenant_id,
                'entity_type' => 'App\Models\Commitment',
                'entity_id' => $event->commitment->id,
                'old_values' => ['status' => 'pending'],
                'new_values' => ['status' => 'missed'],
            ],
            'HealthScoreDropped' => [
                'tenant_id' => $event->client->tenant_id,
                'entity_type' => 'App\Models\Client',
                'entity_id' => $event->client->id,
                'old_values' => ['health_score' => $event->oldScore],
                'new_values' => ['health_score' => $event->newScore],
            ],
            'AlertTriggered' => [
                'tenant_id' => $event->alert->tenant_id,
                'entity_type' => 'App\Models\Alert',
                'entity_id' => $event->alert->id,
                'new_values' => $event->alert->toArray(),
            ],
            default => [],
        };
    }

    /**
     * Map event class to audit action.
     */
    private function mapEventToAction(string $eventClass): string
    {
        return match ($eventClass) {
            'ClientCreated' => 'created',
            'ClientStatusChanged' => 'updated',
            'CommitmentMissed' => 'missed',
            'HealthScoreDropped' => 'score_dropped',
            'AlertTriggered' => 'alert_created',
            default => 'unknown',
        };
    }
}
