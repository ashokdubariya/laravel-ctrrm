<?php

namespace App\Events;

use App\Models\Client;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ClientStatusChanged
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * The client instance.
     *
     * @var \App\Models\Client
     */
    public $client;

    /**
     * The old status.
     *
     * @var string
     */
    public $oldStatus;

    /**
     * The new status.
     *
     * @var string
     */
    public $newStatus;

    /**
     * Create a new event instance.
     */
    public function __construct(Client $client, string $oldStatus, string $newStatus)
    {
        $this->client = $client;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }
}
