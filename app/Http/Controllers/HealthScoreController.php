<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Services\HealthScore\HealthScoreCalculator;
use Illuminate\Http\Request;

class HealthScoreController extends Controller
{
    protected HealthScoreCalculator $calculator;

    public function __construct(HealthScoreCalculator $calculator)
    {
        $this->calculator = $calculator;
    }

    /**
     * Calculate health score for a client.
     */
    public function calculate(Client $client)
    {
        $this->calculator->calculateAndSave($client);
        
        return back()->with('success', 'Health score recalculated successfully.');
    }
    
    /**
     * Display a listing of health scores.
     */
    public function index(Request $request)
    {
        $query = Client::with('owner')
            ->orderBy('health_score', $request->get('sort_dir', 'desc'));
        
        // Filter by health score range
        if ($request->filled('score_range')) {
            switch ($request->score_range) {
                case 'excellent':
                    $query->where('health_score', '>=', 80);
                    break;
                case 'good':
                    $query->whereBetween('health_score', [60, 79]);
                    break;
                case 'fair':
                    $query->whereBetween('health_score', [40, 59]);
                    break;
                case 'poor':
                    $query->where('health_score', '<', 40);
                    break;
            }
        }
        
        $clients = $query->paginate(20);
        
        return view('health-scores.index', compact('clients'));
    }
    
    /**
     * Display health score history.
     */
    public function history(Request $request)
    {
        $query = \App\Models\HealthScoreHistory::with('client')
            ->orderBy('created_at', 'desc');
        
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }
        
        if ($request->filled('from_date')) {
            $query->where('created_at', '>=', $request->from_date);
        }
        
        if ($request->filled('to_date')) {
            $query->where('created_at', '<=', $request->to_date . ' 23:59:59');
        }
        
        $history = $query->paginate(50);
        $clients = Client::orderBy('name')->get();
        
        return view('health-scores.history', compact('history', 'clients'));
    }
}
