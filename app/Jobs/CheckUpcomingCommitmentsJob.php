<?php

namespace App\Jobs;

use App\Models\Commitment;
use App\Models\Alert;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckUpcomingCommitmentsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $upcomingCommitments = Commitment::with('client')
            ->whereIn('status', ['pending', 'in_progress'])
            ->whereBetween('due_date', [now()->addDay(), now()->addDays(3)])
            ->whereDoesntHave('client.alerts', function ($query) {
                $query->where('alert_type', 'commitment_due')
                    ->where('created_at', '>=', now()->subHours(24));
            })
            ->get();

        foreach ($upcomingCommitments as $commitment) {
            Alert::create([
                'tenant_id' => $commitment->tenant_id,
                'client_id' => $commitment->client_id,
                'alert_type' => 'commitment_due',
                'severity' => $commitment->impact_level === 'high' ? 'warning' : 'info',
                'title' => 'Commitment Due Soon',
                'message' => "Commitment '{$commitment->title}' is due on {$commitment->due_date->format('M d, Y')}",
                'metadata' => [
                    'commitment_id' => $commitment->id,
                    'days_until_due' => now()->diffInDays($commitment->due_date),
                ],
            ]);
        }
    }
}
