<?php

namespace App\Listeners;

use App\Events\ClientInactive;
use App\Models\Alert;

class CreateInactivityAlert
{
    /**
     * Handle the event.
     */
    public function handle(ClientInactive $event): void
    {
        $client = $event->client;
        
        // Check if alert already exists (avoid duplicates)
        $existingAlert = Alert::where('client_id', $client->id)
            ->where('alert_type', 'inactivity')
            ->where('is_read', false)
            ->where('created_at', '>', now()->subDays(14))
            ->first();
            
        if ($existingAlert) {
            return;
        }
        
        // Calculate days since last interaction
        $daysSinceInteraction = $client->last_interaction_at 
            ? now()->diffInDays($client->last_interaction_at)
            : null;
        
        // Determine severity based on inactivity duration
        $severity = match (true) {
            $daysSinceInteraction >= 60 => 'critical',
            $daysSinceInteraction >= 30 => 'warning',
            default => 'info'
        };
        
        $daysText = $daysSinceInteraction ? "{$daysSinceInteraction} days" : "an extended period";
        
        Alert::create([
            'tenant_id' => $client->tenant_id,
            'client_id' => $client->id,
            'alert_type' => 'inactivity',
            'severity' => $severity,
            'title' => 'Client Inactivity Detected',
            'message' => "No interactions recorded with {$client->name} for {$daysText}.",
            'action_url' => route('clients.show', $client),
            'is_read' => false,
        ]);
    }
}
