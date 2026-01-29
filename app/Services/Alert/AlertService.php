<?php

namespace App\Services\Alert;

use App\Models\Client;
use App\Models\Alert;
use App\Events\AlertTriggered;
use Illuminate\Support\Collection;

/**
 * AlertService
 * 
 * Manages alert creation, tracking, and resolution.
 */
class AlertService
{
    /**
     * Create a new alert for a client.
     */
    public function createAlert(
        Client $client,
        string $type,
        string $severity,
        string $title,
        string $message,
        array $metadata = []
    ): Alert {
        $alert = Alert::create([
            'tenant_id' => $client->tenant_id,
            'client_id' => $client->id,
            'alert_type' => $type,
            'severity' => $severity,
            'title' => $title,
            'message' => $message,
            'metadata' => $metadata,
            'status' => 'pending',
        ]);

        event(new AlertTriggered($alert));

        return $alert;
    }

    /**
     * Get pending alerts for a client.
     */
    public function getPendingAlertsForClient(Client $client): Collection
    {
        return $client->alerts()
            ->pending()
            ->orderBy('severity', 'desc')
            ->orderBy('triggered_at', 'desc')
            ->get();
    }

    /**
     * Get all pending alerts.
     */
    public function getAllPendingAlerts(): Collection
    {
        return Alert::pending()
            ->with(['client', 'client.owner'])
            ->orderBy('severity', 'desc')
            ->orderBy('triggered_at', 'desc')
            ->get();
    }

    /**
     * Acknowledge an alert.
     */
    public function acknowledgeAlert(Alert $alert, int $userId): void
    {
        $alert->acknowledge($userId);
    }

    /**
     * Dismiss an alert with reason.
     */
    public function dismissAlert(Alert $alert, int $userId, string $reason): void
    {
        $alert->dismiss($userId, $reason);
    }

    /**
     * Get alert count by severity.
     */
    public function getAlertCountBySeverity(): array
    {
        return Alert::pending()
            ->selectRaw('severity, COUNT(*) as count')
            ->groupBy('severity')
            ->pluck('count', 'severity')
            ->toArray();
    }
}
