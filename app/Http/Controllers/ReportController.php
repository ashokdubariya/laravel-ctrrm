<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Commitment;
use App\Models\Interaction;
use App\Models\HealthScoreHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display reports dashboard.
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Health trends report.
     */
    public function healthTrends(Request $request)
    {
        $days = $request->get('days', 30);
        
        $trends = HealthScoreHistory::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('AVG(score) as avg_score'),
                DB::raw('COUNT(DISTINCT client_id) as clients_calculated')
            )
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        $clientDistribution = Client::select(
                DB::raw('
                    CASE 
                        WHEN health_score >= 80 THEN "excellent"
                        WHEN health_score >= 60 THEN "good"
                        WHEN health_score >= 40 THEN "fair"
                        ELSE "poor"
                    END as category
                '),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('category')
            ->get();
        
        return view('reports.health-trends', compact('trends', 'clientDistribution', 'days'));
    }

    /**
     * Commitment performance report.
     */
    public function commitmentPerformance(Request $request)
    {
        $days = $request->get('days', 30);
        
        $stats = Commitment::where('created_at', '>=', now()->subDays($days))
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "completed_on_time" THEN 1 ELSE 0 END) as on_time,
                SUM(CASE WHEN status = "completed_late" THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN status = "missed" THEN 1 ELSE 0 END) as missed,
                SUM(CASE WHEN status IN ("pending", "in_progress") AND due_date < NOW() THEN 1 ELSE 0 END) as overdue,
                AVG(CASE WHEN status = "completed_late" THEN delay_days ELSE 0 END) as avg_delay
            ')
            ->first();
        
        $byType = Commitment::where('created_at', '>=', now()->subDays($days))
            ->select('commitment_type', DB::raw('COUNT(*) as count'))
            ->groupBy('commitment_type')
            ->get();
        
        $byClient = Commitment::with('client')
            ->where('created_at', '>=', now()->subDays($days))
            ->select('client_id', DB::raw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "completed_on_time" THEN 1 ELSE 0 END) as on_time,
                SUM(CASE WHEN status = "missed" THEN 1 ELSE 0 END) as missed
            '))
            ->groupBy('client_id')
            ->having('total', '>', 0)
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();
        
        return view('reports.commitment-performance', compact('stats', 'byType', 'byClient', 'days'));
    }

    /**
     * Interaction analysis report.
     */
    public function interactionAnalysis(Request $request)
    {
        $days = $request->get('days', 30);
        
        $stats = Interaction::where('interaction_date', '>=', now()->subDays($days))
            ->selectRaw('
                COUNT(*) as total,
                AVG(response_time_hours) as avg_response_time,
                SUM(CASE WHEN sentiment = "positive" THEN 1 ELSE 0 END) as positive,
                SUM(CASE WHEN sentiment = "neutral" THEN 1 ELSE 0 END) as neutral,
                SUM(CASE WHEN sentiment = "negative" THEN 1 ELSE 0 END) as negative
            ')
            ->first();
        
        $byType = Interaction::where('interaction_date', '>=', now()->subDays($days))
            ->select('type', DB::raw('COUNT(*) as count'))
            ->groupBy('type')
            ->get();
        
        $byClient = Interaction::with('client')
            ->where('interaction_date', '>=', now()->subDays($days))
            ->select('client_id', DB::raw('
                COUNT(*) as count,
                AVG(response_time_hours) as avg_response_time
            '))
            ->groupBy('client_id')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();
        
        $timeline = Interaction::select(
                DB::raw('DATE(interaction_date) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->where('interaction_date', '>=', now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        return view('reports.interaction-analysis', compact('stats', 'byType', 'byClient', 'timeline', 'days'));
    }

    /**
     * Commitment rate report (alias for commitmentPerformance).
     */
    public function commitmentRate(Request $request)
    {
        return $this->commitmentPerformance($request);
    }

    /**
     * Client risk report.
     */
    public function clientRisk(Request $request)
    {
        $riskClients = Client::where(function($query) {
                $query->where('health_score', '<', 40)
                    ->orWhere('status', 'at_risk')
                    ->orWhere('status', 'churned');
            })
            ->with('owner')
            ->orderBy('health_score', 'asc')
            ->get();
        
        return view('reports.client-risk', compact('riskClients'));
    }

    /**
     * Export client risk report.
     */
    public function exportClientRisk()
    {
        $riskClients = Client::where(function($query) {
                $query->where('health_score', '<', 40)
                    ->orWhere('status', 'at_risk')
                    ->orWhere('status', 'churned');
            })
            ->with('owner')
            ->orderBy('health_score', 'asc')
            ->get();
        
        $filename = 'client-risk-report-' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($riskClients) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, ['Client Name', 'Email', 'Tier', 'Health Score', 'Status', 'Owner', 'Last Interaction']);
            
            // Add data rows
            foreach ($riskClients as $client) {
                fputcsv($file, [
                    $client->name,
                    $client->email,
                    ucfirst($client->tier),
                    $client->health_score,
                    ucfirst(str_replace('_', ' ', $client->status)),
                    $client->owner->name ?? 'Unassigned',
                    $client->last_interaction_date?->format('Y-m-d') ?? 'Never'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Health trend for specific client.
     */
    public function healthTrend(Client $client)
    {
        $history = $client->healthScoreHistory()
            ->orderBy('created_at', 'desc')
            ->limit(30)
            ->get();
        
        return view('reports.health-trend-client', compact('client', 'history'));
    }

    /**
     * Export report data.
     */
    public function export(Request $request)
    {
        $type = $request->get('type', 'health-trends');
        $days = $request->get('days', 30);
        
        $filename = $type . '-report-' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($type, $days) {
            $file = fopen('php://output', 'w');
            
            switch ($type) {
                case 'health-trends':
                    fputcsv($file, ['Date', 'Average Score', 'Clients Calculated']);
                    $trends = HealthScoreHistory::select(
                            DB::raw('DATE(created_at) as date'),
                            DB::raw('AVG(score) as avg_score'),
                            DB::raw('COUNT(DISTINCT client_id) as clients_calculated')
                        )
                        ->where('created_at', '>=', now()->subDays($days))
                        ->groupBy('date')
                        ->orderBy('date')
                        ->get();
                    
                    foreach ($trends as $trend) {
                        fputcsv($file, [
                            $trend->date,
                            round($trend->avg_score, 2),
                            $trend->clients_calculated
                        ]);
                    }
                    break;
                
                case 'commitments':
                    fputcsv($file, ['Client', 'Type', 'Due Date', 'Status', 'Assigned To']);
                    $commitments = Commitment::with(['client', 'assignedTo'])
                        ->where('created_at', '>=', now()->subDays($days))
                        ->get();
                    
                    foreach ($commitments as $commitment) {
                        fputcsv($file, [
                            $commitment->client->name,
                            ucfirst(str_replace('_', ' ', $commitment->commitment_type)),
                            $commitment->due_date->format('Y-m-d'),
                            ucfirst(str_replace('_', ' ', $commitment->status)),
                            $commitment->assignedTo->name ?? 'Unassigned'
                        ]);
                    }
                    break;
                
                case 'interactions':
                    fputcsv($file, ['Client', 'Type', 'Date', 'Sentiment', 'Response Time (hrs)', 'Logged By']);
                    $interactions = Interaction::with(['client', 'user'])
                        ->where('interaction_date', '>=', now()->subDays($days))
                        ->get();
                    
                    foreach ($interactions as $interaction) {
                        fputcsv($file, [
                            $interaction->client->name,
                            ucfirst(str_replace('_', ' ', $interaction->type)),
                            $interaction->interaction_date->format('Y-m-d'),
                            ucfirst($interaction->sentiment ?? 'N/A'),
                            $interaction->response_time_hours ?? 'N/A',
                            $interaction->user->name ?? 'System'
                        ]);
                    }
                    break;
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
