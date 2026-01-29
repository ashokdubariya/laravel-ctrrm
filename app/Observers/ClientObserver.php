<?php

namespace App\Observers;

use App\Models\Client;
use App\Models\TimelineEvent;

class ClientObserver
{
    /**
     * Handle the Client "created" event.
     */
    public function created(Client $client): void
    {
        TimelineEvent::create([
            'tenant_id' => $client->tenant_id,
            'client_id' => $client->id,
            'user_id' => $client->owner_id,
            'event_type' => 'client_created',
            'title' => 'Client Added',
            'description' => "Client '{$client->name}' was added to the system",
            'metadata' => [
                'engagement_type' => $client->engagement_type,
                'contract_value' => $client->contract_value,
            ],
            'icon' => 'user-plus',
            'color' => 'green',
        ]);
    }

    /**
     * Handle the Client "updated" event.
     */
    public function updated(Client $client): void
    {
        // If status changed
        if ($client->isDirty('status')) {
            $oldStatus = $client->getOriginal('status');
            $newStatus = $client->status;
            
            TimelineEvent::create([
                'tenant_id' => $client->tenant_id,
                'client_id' => $client->id,
                'user_id' => auth()->id(),
                'event_type' => 'client_status_changed',
                'title' => 'Status Changed',
                'description' => "Client status changed from {$oldStatus} to {$newStatus}",
                'metadata' => [
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                ],
                'icon' => 'exchange-alt',
                'color' => $newStatus === 'at_risk' ? 'red' : ($newStatus === 'active' ? 'green' : 'yellow'),
            ]);
        }

        // If owner changed
        if ($client->isDirty('owner_id')) {
            $oldOwnerId = $client->getOriginal('owner_id');
            $oldOwner = \App\Models\User::find($oldOwnerId);
            $newOwner = $client->owner;
            
            TimelineEvent::create([
                'tenant_id' => $client->tenant_id,
                'client_id' => $client->id,
                'user_id' => auth()->id(),
                'event_type' => 'client_owner_changed',
                'title' => 'Owner Changed',
                'description' => "Client owner changed from {$oldOwner?->name} to {$newOwner->name}",
                'metadata' => [
                    'old_owner_id' => $oldOwnerId,
                    'new_owner_id' => $client->owner_id,
                ],
                'icon' => 'user-shield',
                'color' => 'blue',
            ]);
        }
    }
}
