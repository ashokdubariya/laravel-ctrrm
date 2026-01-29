<?php

namespace App\Events;

use App\Models\Commitment;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CommitmentMissed
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * The commitment instance.
     *
     * @var \App\Models\Commitment
     */
    public $commitment;

    /**
     * Create a new event instance.
     */
    public function __construct(Commitment $commitment)
    {
        $this->commitment = $commitment;
    }
}
