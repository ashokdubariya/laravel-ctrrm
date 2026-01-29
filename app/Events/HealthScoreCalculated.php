<?php

namespace App\Events;

use App\Models\Client;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class HealthScoreCalculated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Client $client;
    public int $score;

    public function __construct(Client $client, int $score)
    {
        $this->client = $client;
        $this->score = $score;
    }
}
