<?php

namespace App\Jobs;

use App\Models\Commitment;
use App\Models\Alert;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckOverdueCommitmentsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $overdueCommitments = Commitment::with('client')
            ->whereIn('status', ['pending', 'in_progress'])
            ->where('due_date', '<', now())
            ->whereDoesntHave('client.alerts', function ($query) {
                $query->where('alert_type', 'commitment_due')
                    ->where('created_at', '>=', now()->subHours(24));
            })
            ->get();

        foreach ($overdueCommitments as $commitment) {
            Alert::create([
                'tenant_id' => $commitment->tenant_id,
                'client_id' => $commitment->client_id,
                'alert_type' => 'commitment_missed',
                'severity' => $commitment->impact_level === 'high' ? 'critical' : 'warning',
                'title' => 'Commitment Overdue',
                'message' => "Commitment '{$commitment->title}' was due on {$commitment->due_date->format('M d, Y')}",
                'metadata' => [
                    'commitment_id' => $commitment->id,
                    'days_overdue' => now()->diffInDays($commitment->due_date),
                ],
            ]);
        }
    }
}
