<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Commitment;
use App\Models\Alert;
use App\Models\Interaction;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $tenant = $user->tenant;
        
        // Key metrics
        $totalClients = Client::count();
        $activeClients = Client::where('status', 'active')->count();
        $atRiskClients = Client::where('status', 'at_risk')->count();
        $churnedClients = Client::where('status', 'churned')->count();
        $avgHealthScore = round(Client::avg('health_score') ?? 0);
        
        // Total commitments and interactions
        $totalCommitments = Commitment::count();
        $totalInteractions = Interaction::count();
        $totalAlerts = Alert::count();
        $activeAlerts = Alert::where('is_read', false)->count();
        
        // Commitments
        $overdueCommitments = Commitment::whereIn('status', ['pending', 'in_progress'])
            ->where('due_date', '<', now())
            ->count();
        $dueSoonCommitments = Commitment::whereIn('status', ['pending', 'in_progress'])
            ->whereBetween('due_date', [now(), now()->addDays(7)])
            ->count();
        $inProgressCommitments = Commitment::where('status', 'in_progress')->count();
        
        // Recent activity stats (last 30 days)
        $last30DaysInteractions = Interaction::where('created_at', '>=', now()->subDays(30))->count();
        $last30DaysCommitments = Commitment::where('created_at', '>=', now()->subDays(30))->count();
        $last30DaysAlerts = Alert::where('created_at', '>=', now()->subDays(30))->count();
        
        // Sentiment analysis (last 30 days)
        $sentimentStats = Interaction::where('created_at', '>=', now()->subDays(30))
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN sentiment = "positive" THEN 1 ELSE 0 END) as positive,
                SUM(CASE WHEN sentiment = "neutral" THEN 1 ELSE 0 END) as neutral,
                SUM(CASE WHEN sentiment = "negative" THEN 1 ELSE 0 END) as negative
            ')
            ->first();
        
        // Recent clients by health score
        $recentClients = Client::with('owner')
            ->latest()
            ->take(5)
            ->get();
        
        // Clients at risk
        $clientsAtRisk = Client::with('owner')
            ->where('health_score', '<', 70)
            ->orderBy('health_score')
            ->take(5)
            ->get();
        
        // Upcoming commitments
        $upcomingCommitments = Commitment::with(['client', 'owner'])
            ->whereIn('status', ['pending', 'in_progress'])
            ->where('due_date', '>=', now())
            ->orderBy('due_date')
            ->take(10)
            ->get();
        
        // Recent interactions
        $recentInteractions = Interaction::with(['client', 'logger'])
            ->latest('interaction_date')
            ->take(10)
            ->get();
        
        // Unread alerts
        $unreadAlerts = Alert::with('client')
            ->where('is_read', false)
            ->orderByRaw("FIELD(severity, 'critical', 'warning', 'info')")
            ->latest()
            ->take(5)
            ->get();
        
        // Health score distribution
        $healthScoreDistribution = [
            'excellent' => Client::where('health_score', '>=', 80)->count(),
            'good' => Client::whereBetween('health_score', [60, 79])->count(),
            'fair' => Client::whereBetween('health_score', [40, 59])->count(),
            'poor' => Client::where('health_score', '<', 40)->count(),
        ];
        
        // Client status distribution
        $clientStatusDistribution = [
            'active' => $activeClients,
            'at_risk' => $atRiskClients,
            'paused' => Client::where('status', 'paused')->count(),
            'churned' => $churnedClients,
            'won_back' => Client::where('status', 'won_back')->count(),
        ];
        
        // Commitment success rate (last 30 days)
        $completedCommitments = Commitment::where('completed_at', '>=', now()->subDays(30))
            ->whereIn('status', ['completed_on_time', 'completed_late', 'missed'])
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "completed_on_time" THEN 1 ELSE 0 END) as on_time,
                SUM(CASE WHEN status = "completed_late" THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN status = "missed" THEN 1 ELSE 0 END) as missed
            ')
            ->first();
        
        // Top performing clients (highest health scores)
        $topPerformingClients = Client::with('owner')
            ->where('health_score', '>=', 80)
            ->orderBy('health_score', 'desc')
            ->take(5)
            ->get();
        
        // Team activity (if admin/manager)
        $teamActivity = null;
        if ($user->isAdmin() || $user->isManager()) {
            $teamActivity = User::where('tenant_id', $tenant->id)
                ->withCount([
                    'interactions' => function($query) {
                        $query->where('created_at', '>=', now()->subDays(30));
                    },
                    'commitments' => function($query) {
                        $query->where('created_at', '>=', now()->subDays(30));
                    }
                ])
                ->orderBy('interactions_count', 'desc')
                ->take(5)
                ->get();
        }
        
        return view('dashboard', compact(
            'totalClients',
            'activeClients',
            'atRiskClients',
            'churnedClients',
            'avgHealthScore',
            'totalCommitments',
            'totalInteractions',
            'totalAlerts',
            'activeAlerts',
            'overdueCommitments',
            'dueSoonCommitments',
            'inProgressCommitments',
            'last30DaysInteractions',
            'last30DaysCommitments',
            'last30DaysAlerts',
            'sentimentStats',
            'recentClients',
            'clientsAtRisk',
            'upcomingCommitments',
            'recentInteractions',
            'unreadAlerts',
            'healthScoreDistribution',
            'clientStatusDistribution',
            'completedCommitments',
            'topPerformingClients',
            'teamActivity'
        ));
    }
}
