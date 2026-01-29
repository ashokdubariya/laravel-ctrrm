<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use App\Services\HealthScore\HealthScoreCalculator;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of clients.
     */
    public function index(Request $request)
    {
        $query = Client::with('owner');
        
        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('primary_contact_name', 'like', "%{$search}%")
                  ->orWhere('primary_contact_email', 'like', "%{$search}%");
            });
        }
        
        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Health score filter
        if ($request->filled('health_score')) {
            switch ($request->health_score) {
                case 'high':
                    $query->where('health_score', '>=', 80);
                    break;
                case 'medium':
                    $query->whereBetween('health_score', [50, 79]);
                    break;
                case 'low':
                    $query->where('health_score', '<', 50);
                    break;
            }
        }
        
        // Sorting
        $sort = $request->get('sort', 'health_score');
        switch ($sort) {
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'created_at':
                $query->orderBy('created_at', 'desc');
                break;
            case 'last_interaction':
                $query->orderBy('last_interaction_at', 'desc');
                break;
            default:
                $query->orderByRaw('health_score IS NULL, health_score DESC');
        }
        
        $clients = $query->paginate(20)->withQueryString();
        $owners = User::orderBy('name')->get();
        
        // Calculate stats
        $stats = [
            'total' => Client::count(),
            'active' => Client::where('status', 'active')->count(),
            'at_risk' => Client::where('status', 'at_risk')->count(),
            'churned' => Client::where('status', 'churned')->count(),
            'inactive' => Client::where('status', 'inactive')->count(),
            'avg_health_score' => round(Client::avg('health_score') ?? 0),
        ];
        
        return view('clients.index', compact('clients', 'owners', 'stats'));
    }

    /**
     * Show the form for creating a new client.
     */
    public function create()
    {
        $owners = User::where('status', 'active')->orderBy('name')->get();
        return view('clients.create', compact('owners'));
    }

    /**
     * Store a newly created client.
     */
    public function store(Request $request)
    {
        // Accept both simplified and full field names for flexibility
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:clients,email',
            'company' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'tier' => 'required|in:bronze,silver,gold,platinum',
            'owner_id' => 'nullable|exists:users,id',
            'engagement_type' => 'nullable|in:retainer,project,support,consulting,custom',
            'relationship_start_date' => 'nullable|date',
            'contract_value' => 'nullable|numeric|min:0',
            'industry' => 'nullable|string|max:100',
            'status' => 'required|in:active,paused,at_risk,churned,won_back,inactive',
            'notes' => 'nullable|string',
        ]);
        
        // Map simplified names to database columns
        $clientData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company_name' => $validated['company'] ?? null,
            'primary_contact_email' => $validated['email'],
            'primary_contact_phone' => $validated['phone'] ?? null,
            'tier' => $validated['tier'],
            'owner_id' => $validated['owner_id'] ?? auth()->id(),
            'engagement_type' => $validated['engagement_type'] ?? 'retainer',
            'relationship_start_date' => $validated['relationship_start_date'] ?? now(),
            'contract_value' => $validated['contract_value'] ?? null,
            'industry' => $validated['industry'] ?? null,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ];
        
        $client = Client::create($clientData);
        
        return redirect()->route('clients.index')
            ->with('success', 'Client created successfully.');
    }

    /**
     * Display the specified client.
     */
    public function show(Client $client)
    {
        $client->load([
            'owner',
            'commitments' => fn($q) => $q->latest()->limit(10),
            'interactions' => fn($q) => $q->latest('interaction_date')->limit(10),
            'alerts' => fn($q) => $q->where('is_read', false)->latest(),
            'healthScoreHistory' => fn($q) => $q->latest()->limit(30),
            'timelineEvents' => fn($q) => $q->latest()->limit(20)
        ]);
        
        // Calculate metrics
        $commitmentStats = $client->commitments()
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "completed_on_time" THEN 1 ELSE 0 END) as on_time,
                SUM(CASE WHEN status = "completed_late" THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN status = "missed" THEN 1 ELSE 0 END) as missed,
                SUM(CASE WHEN status IN ("pending", "in_progress") AND due_date < ? THEN 1 ELSE 0 END) as overdue
            ', [now()])
            ->first();
        
        $interactionStats = $client->interactions()
            ->selectRaw('
                COUNT(*) as total,
                AVG(response_time_hours) as avg_response_time,
                SUM(CASE WHEN sentiment = "positive" THEN 1 ELSE 0 END) as positive_count,
                SUM(CASE WHEN sentiment = "negative" THEN 1 ELSE 0 END) as negative_count
            ')
            ->first();
        
        return view('clients.show', compact('client', 'commitmentStats', 'interactionStats'));
    }

    /**
     * Show the form for editing the client.
     */
    public function edit(Client $client)
    {
        $owners = User::where('status', 'active')->orderBy('name')->get();
        return view('clients.edit', compact('client', 'owners'));
    }

    /**
     * Update the specified client.
     */
    public function update(Request $request, Client $client)
    {
        // Accept both simplified and full field names for flexibility
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:clients,email,' . $client->id,
            'company' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'tier' => 'nullable|in:bronze,silver,gold,platinum',
            'owner_id' => 'nullable|exists:users,id',
            'engagement_type' => 'nullable|in:retainer,project,support,consulting,custom',
            'relationship_start_date' => 'nullable|date',
            'contract_value' => 'nullable|numeric|min:0',
            'industry' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,paused,at_risk,churned,won_back,inactive',
            'notes' => 'nullable|string',
        ]);
        
        // Map simplified names to database columns
        $clientData = [
            'name' => $validated['name'],
            'email' => $validated['email'] ?? $client->email,
            'company_name' => $validated['company'] ?? $client->company_name,
            'primary_contact_email' => $validated['email'] ?? $client->primary_contact_email,
            'primary_contact_phone' => $validated['phone'] ?? $client->primary_contact_phone,
            'tier' => $validated['tier'] ?? $client->tier,
            'owner_id' => $validated['owner_id'] ?? $client->owner_id,
            'engagement_type' => $validated['engagement_type'] ?? $client->engagement_type,
            'relationship_start_date' => $validated['relationship_start_date'] ?? $client->relationship_start_date,
            'contract_value' => $validated['contract_value'] ?? $client->contract_value,
            'industry' => $validated['industry'] ?? $client->industry,
            'status' => $validated['status'] ?? $client->status,
            'notes' => $validated['notes'] ?? $client->notes,
        ];
        
        $client->update($clientData);
        
        return redirect()->route('clients.index')
            ->with('success', 'Client updated successfully.');
    }

    /**
     * Remove the specified client.
     */
    public function destroy(Client $client)
    {
        $client->delete();
        
        return redirect()->route('clients.index')
            ->with('success', 'Client deleted successfully.');
    }

    /**
     * Display the client's timeline.
     */
    public function timeline(Client $client)
    {
        $client->load([
            'interactions' => fn($q) => $q->latest('interaction_date')->limit(50),
            'commitments' => fn($q) => $q->latest()->limit(50),
            'healthScoreHistory' => fn($q) => $q->latest()->limit(50)
        ]);
        
        return view('clients.timeline', compact('client'));
    }
}
