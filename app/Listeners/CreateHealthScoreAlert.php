<?php

namespace App\Listeners;

use App\Events\HealthScoreCalculated;
use App\Models\Alert;

class CreateHealthScoreAlert
{
    /**
     * Handle the event.
     */
    public function handle(HealthScoreCalculated $event): void
    {
        // Only create alert if score is below threshold
        if ($event->score >= 60) {
            return;
        }
        
        // Determine severity based on score
        $severity = match (true) {
            $event->score < 40 => 'critical',
            $event->score < 60 => 'warning',
            default => 'info'
        };
        
        // Check if a similar alert already exists (avoid duplicates)
        $existingAlert = Alert::where('client_id', $event->client->id)
            ->where('alert_type', 'low_health_score')
            ->where('is_read', false)
            ->where('created_at', '>', now()->subDays(7))
            ->first();
            
        if ($existingAlert) {
            return;
        }
        
        Alert::create([
            'tenant_id' => $event->client->tenant_id,
            'client_id' => $event->client->id,
            'alert_type' => 'low_health_score',
            'severity' => $severity,
            'title' => 'Low Health Score Alert',
            'message' => "Client {$event->client->name} has a health score of {$event->score}, which is below the acceptable threshold.",
            'action_url' => route('clients.show', $event->client),
            'is_read' => false,
        ]);
    }
}
