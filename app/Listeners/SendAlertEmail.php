<?php

namespace App\Listeners;

use App\Notifications\AlertNotification;
use App\Models\TenantSetting;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendAlertEmail implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle($event): void
    {
        if (!isset($event->alert)) {
            return;
        }

        $alert = $event->alert;

        // Check if email notifications are enabled for this tenant
        $emailEnabled = TenantSetting::where('tenant_id', $alert->tenant_id)
            ->where('key', 'email_notifications')
            ->where('value', 'true')
            ->exists();
            
        if (!$emailEnabled) {
            return; // Email notifications are disabled
        }

        // Get users who should be notified (assigned user or all tenant admins)
        $users = $alert->assigned_to_id 
            ? [$alert->assignedTo]
            : $alert->tenant->users()->where('role', 'admin')->get();

        // Send notification to each user
        foreach ($users as $user) {
            if ($user && $user->status === 'active') {
                $user->notify(new AlertNotification($alert));
            }
        }
    }
}
