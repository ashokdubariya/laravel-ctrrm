<?php

namespace App\Notifications;

use App\Models\User;
use App\Models\Alert;
use App\Models\Client;
use App\Models\Commitment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\DB;

class DailyDigestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $stats = $this->getStats($notifiable);

        $mail = (new MailMessage)
            ->subject("Your Daily Digest - " . now()->format('M d, Y'))
            ->greeting("Good morning, {$notifiable->name}!")
            ->line('Here\'s your daily summary of client relationship activities:');

        // Critical Alerts
        if ($stats['critical_alerts'] > 0) {
            $mail->line("{$stats['critical_alerts']} Critical Alerts require immediate attention");
        }

        // Commitments Due Today
        if ($stats['commitments_due_today'] > 0) {
            $mail->line("{$stats['commitments_due_today']} Commitments are due today");
        }

        // Health Score Drops
        if ($stats['health_drops'] > 0) {
            $mail->line("{$stats['health_drops']} Clients experienced health score drops");
        }

        // At-Risk Clients
        if ($stats['at_risk_clients'] > 0) {
            $mail->line("{$stats['at_risk_clients']} Clients are currently at risk");
        }

        // Overdue Commitments
        if ($stats['overdue_commitments'] > 0) {
            $mail->line("{$stats['overdue_commitments']} Overdue Commitments need resolution");
        }

        $mail->action('View Dashboard', url('/dashboard'))
            ->line('Quick Stats:')
            ->line("Total Active Clients: {$stats['total_clients']}")
            ->line("Average Health Score: {$stats['avg_health_score']}")
            ->line("Total Interactions (Last 24h): {$stats['interactions_24h']}")
            ->line("Upcoming Commitments (Next 7 days): {$stats['upcoming_commitments']}");

        return $mail;
    }

    /**
     * Get statistics for the user's tenant.
     */
    private function getStats(User $user): array
    {
        $tenantId = $user->tenant_id;
        $yesterday = now()->subDay();

        return [
            'critical_alerts' => Alert::where('tenant_id', $tenantId)
                ->where('severity', 'critical')
                ->where('status', 'pending')
                ->count(),

            'commitments_due_today' => Commitment::where('tenant_id', $tenantId)
                ->whereDate('due_date', now()->toDateString())
                ->where('status', 'pending')
                ->count(),

            'health_drops' => Client::where('tenant_id', $tenantId)
                ->where('health_score_updated_at', '>=', $yesterday)
                ->whereColumn('health_score', '<', 'previous_health_score')
                ->count(),

            'at_risk_clients' => Client::where('tenant_id', $tenantId)
                ->where('status', 'at_risk')
                ->count(),

            'overdue_commitments' => Commitment::where('tenant_id', $tenantId)
                ->where('status', 'overdue')
                ->count(),

            'total_clients' => Client::where('tenant_id', $tenantId)
                ->where('status', '!=', 'churned')
                ->count(),

            'avg_health_score' => round(
                Client::where('tenant_id', $tenantId)
                    ->where('status', '!=', 'churned')
                    ->avg('health_score') ?? 0,
                1
            ),

            'interactions_24h' => DB::table('interactions')
                ->where('tenant_id', $tenantId)
                ->where('created_at', '>=', $yesterday)
                ->count(),

            'upcoming_commitments' => Commitment::where('tenant_id', $tenantId)
                ->whereBetween('due_date', [now(), now()->addWeek()])
                ->where('status', 'pending')
                ->count(),
        ];
    }
}
