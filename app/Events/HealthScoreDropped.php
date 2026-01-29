<?php

namespace App\Events;

use App\Models\Client;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class HealthScoreDropped
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * The client instance.
     *
     * @var \App\Models\Client
     */
    public $client;

    /**
     * The old health score.
     *
     * @var float
     */
    public $oldScore;

    /**
     * The new health score.
     *
     * @var float
     */
    public $newScore;

    /**
     * The drop amount.
     *
     * @var float
     */
    public $dropAmount;

    /**
     * Create a new event instance.
     */
    public function __construct(Client $client, float $oldScore, float $newScore)
    {
        $this->client = $client;
        $this->oldScore = $oldScore;
        $this->newScore = $newScore;
        $this->dropAmount = $oldScore - $newScore;
    }
}
