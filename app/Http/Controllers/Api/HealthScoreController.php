<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Services\HealthScoreService;
use Illuminate\Http\Request;

class HealthScoreController extends Controller
{
    protected $healthScoreService;

    public function __construct(HealthScoreService $healthScoreService)
    {
        $this->healthScoreService = $healthScoreService;
    }

    public function history(Client $client)
    {
        $scores = $client->healthScores()
            ->orderBy('calculated_at', 'desc')
            ->limit(30)
            ->get();

        return response()->json($scores);
    }

    public function calculate(Client $client)
    {
        $score = $this->healthScoreService->calculateHealthScore($client);

        return response()->json([
            'score' => $score,
            'client' => $client->fresh('healthScores'),
        ]);
    }
}
