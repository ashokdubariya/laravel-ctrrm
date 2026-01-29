<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Commitment;
use App\Models\Interaction;
use App\Models\HealthScoreHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TimelineController extends Controller
{
    /**
     * Display client timeline.
     */
    public function show(Client $client)
    {
        // Gather all events for the client
        $events = collect();

        // Get commitments
        $commitments = Commitment::where('client_id', $client->id)
            ->get()
            ->map(function ($commitment) {
                return [
                    'type' => 'commitment',
                    'icon' => 'check-circle',
                    'color' => $this->getCommitmentColor($commitment->status),
                    'title' => ucfirst(str_replace('_', ' ', $commitment->commitment_type)),
                    'description' => $commitment->description,
                    'status' => ucfirst(str_replace('_', ' ', $commitment->status)),
                    'date' => $commitment->created_at,
                    'meta' => [
                        'due_date' => $commitment->due_date,
                        'priority' => $commitment->priority,
                    ],
                ];
            });

        // Get interactions
        $interactions = Interaction::where('client_id', $client->id)
            ->with('user')
            ->get()
            ->map(function ($interaction) {
                return [
                    'type' => 'interaction',
                    'icon' => $this->getInteractionIcon($interaction->type),
                    'color' => 'blue',
                    'title' => ucfirst(str_replace('_', ' ', $interaction->type)),
                    'description' => $interaction->summary ?? 'No summary',
                    'user' => $interaction->user->name ?? 'System',
                    'date' => $interaction->interaction_date,
                    'meta' => [
                        'sentiment' => $interaction->sentiment,
                        'duration' => $interaction->duration_minutes,
                    ],
                ];
            });

        // Get health score changes
        $healthChanges = HealthScoreHistory::where('client_id', $client->id)
            ->get()
            ->map(function ($history) {
                return [
                    'type' => 'health_score',
                    'icon' => 'heart',
                    'color' => $this->getHealthColor($history->score),
                    'title' => 'Health Score Updated',
                    'description' => "Score changed to {$history->score}",
                    'date' => $history->created_at,
                    'meta' => [
                        'score' => $history->score,
                        'change' => $history->change_amount ?? 0,
                    ],
                ];
            });

        // Merge and sort all events
        $events = $commitments
            ->concat($interactions)
            ->concat($healthChanges)
            ->sortByDesc('date')
            ->values();
        
        return view('timeline.show', compact('client', 'events'));
    }

    /**
     * Display global timeline.
     */
    public function index(Request $request)
    {
        $days = $request->get('days', 7);
        $type = $request->get('type', 'all');

        $events = collect();

        if (in_array($type, ['all', 'commitments'])) {
            $commitments = Commitment::where('created_at', '>=', now()->subDays($days))
                ->with('client')
                ->get()
                ->map(function ($commitment) {
                    return [
                        'type' => 'commitment',
                        'icon' => 'check-circle',
                        'color' => $this->getCommitmentColor($commitment->status),
                        'title' => $commitment->client->name . ' - ' . ucfirst(str_replace('_', ' ', $commitment->commitment_type)),
                        'description' => $commitment->description,
                        'status' => ucfirst(str_replace('_', ' ', $commitment->status)),
                        'date' => $commitment->created_at,
                        'client_id' => $commitment->client_id,
                    ];
                });
            $events = $events->concat($commitments);
        }

        if (in_array($type, ['all', 'interactions'])) {
            $interactions = Interaction::where('interaction_date', '>=', now()->subDays($days))
                ->with(['client', 'user'])
                ->get()
                ->map(function ($interaction) {
                    return [
                        'type' => 'interaction',
                        'icon' => $this->getInteractionIcon($interaction->type),
                        'color' => 'blue',
                        'title' => $interaction->client->name . ' - ' . ucfirst(str_replace('_', ' ', $interaction->type)),
                        'description' => $interaction->summary ?? 'No summary',
                        'user' => $interaction->user->name ?? 'System',
                        'date' => $interaction->interaction_date,
                        'client_id' => $interaction->client_id,
                    ];
                });
            $events = $events->concat($interactions);
        }

        $events = $events->sortByDesc('date')->values();

        return view('timeline.index', compact('events', 'days', 'type'));
    }

    protected function getCommitmentColor($status)
    {
        return match ($status) {
            'completed_on_time' => 'green',
            'completed_late' => 'yellow',
            'in_progress' => 'blue',
            'pending' => 'gray',
            'missed' => 'red',
            default => 'gray',
        };
    }

    protected function getHealthColor($score)
    {
        if ($score >= 80) return 'green';
        if ($score >= 60) return 'blue';
        if ($score >= 40) return 'yellow';
        return 'red';
    }

    protected function getInteractionIcon($type)
    {
        return match ($type) {
            'email' => 'mail',
            'phone' => 'phone',
            'meeting' => 'calendar',
            'chat' => 'chat',
            default => 'message',
        };
    }
}
