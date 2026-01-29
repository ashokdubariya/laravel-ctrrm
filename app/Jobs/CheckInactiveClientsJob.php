<?php

namespace App\Jobs;

use App\Models\Client;
use App\Models\Alert;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckInactiveClientsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $inactiveThreshold = 30; // days
        
        $inactiveClients = Client::where('status', 'active')
            ->where(function ($query) use ($inactiveThreshold) {
                $query->where('last_interaction_date', '<', now()->subDays($inactiveThreshold))
                    ->orWhereNull('last_interaction_date');
            })
            ->whereDoesntHave('alerts', function ($query) {
                $query->where('alert_type', 'no_interaction')
                    ->where('created_at', '>=', now()->subDays(7));
            })
            ->get();

        foreach ($inactiveClients as $client) {
            $daysSinceInteraction = $client->last_interaction_date 
                ? now()->diffInDays($client->last_interaction_date)
                : 'N/A';

            Alert::create([
                'tenant_id' => $client->tenant_id,
                'client_id' => $client->id,
                'alert_type' => 'no_interaction',
                'severity' => $daysSinceInteraction > 60 ? 'critical' : 'warning',
                'title' => 'No Recent Interaction',
                'message' => $client->last_interaction_date
                    ? "No interaction logged in {$daysSinceInteraction} days"
                    : "No interactions logged for this client",
                'metadata' => [
                    'last_interaction_date' => $client->last_interaction_date?->toDateString(),
                    'days_since_interaction' => $daysSinceInteraction,
                ],
            ]);
        }
    }
}
