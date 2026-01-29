<?php

namespace App\Listeners;

use App\Events\CommitmentMissed;
use App\Models\Alert;

class CreateMissedCommitmentAlert
{
    /**
     * Handle the event.
     */
    public function handle(CommitmentMissed $event): void
    {
        $commitment = $event->commitment;
        
        // Check if alert already exists for this commitment
        $existingAlert = Alert::where('client_id', $commitment->client_id)
            ->where('alert_type', 'missed_commitment')
            ->where('related_id', $commitment->id)
            ->where('related_type', 'commitment')
            ->first();
            
        if ($existingAlert) {
            return;
        }
        
        // Determine severity based on commitment priority
        $severity = match ($commitment->priority ?? 'medium') {
            'critical' => 'critical',
            'high' => 'critical',
            'medium' => 'warning',
            'low' => 'info',
            default => 'warning'
        };
        
        Alert::create([
            'tenant_id' => $commitment->tenant_id,
            'client_id' => $commitment->client_id,
            'alert_type' => 'missed_commitment',
            'severity' => $severity,
            'title' => 'Missed Commitment',
            'message' => "Commitment '{$commitment->title}' was missed for client {$commitment->client->name}.",
            'action_url' => route('commitments.show', $commitment),
            'related_type' => 'commitment',
            'related_id' => $commitment->id,
            'is_read' => false,
        ]);
    }
}
