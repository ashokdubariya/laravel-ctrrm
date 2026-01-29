<?php

namespace App\Jobs;

use App\Models\Client;
use App\Models\Alert;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckHealthScoreDropsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $clients = Client::with(['healthScoreHistory' => function ($query) {
                $query->latest()->take(2);
            }])
            ->get();

        foreach ($clients as $client) {
            $history = $client->healthScoreHistory;
            
            if ($history->count() < 2) {
                continue;
            }

            $latest = $history->first();
            $previous = $history->last();
            
            $drop = $previous->score - $latest->score;
            
            // Alert if score dropped by 15 or more points
            if ($drop >= 15) {
                $severity = $drop >= 30 ? 'critical' : ($drop >= 20 ? 'warning' : 'info');
                
                Alert::create([
                    'tenant_id' => $client->tenant_id,
                    'client_id' => $client->id,
                    'alert_type' => 'health_drop',
                    'severity' => $severity,
                    'title' => 'Health Score Drop Detected',
                    'message' => "Health score dropped by {$drop} points from {$previous->score} to {$latest->score}",
                    'metadata' => [
                        'previous_score' => $previous->score,
                        'current_score' => $latest->score,
                        'drop_amount' => $drop,
                    ],
                ]);
            }
        }
    }
}
