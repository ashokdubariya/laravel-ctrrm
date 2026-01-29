<?php

namespace App\Http\Controllers;

use App\Models\Interaction;
use App\Models\Client;
use App\Models\User;
use App\Models\Commitment;
use Illuminate\Http\Request;

class InteractionController extends Controller
{
    /**
     * Display a listing of interactions.
     */
    public function index(Request $request)
    {
        $query = Interaction::with(['client', 'loggedBy', 'commitment']);
        
        // Filters
        if ($request->filled('search')) {
            $query->where('summary', 'like', "%{$request->search}%");
        }
        
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->filled('sentiment')) {
            $query->where('sentiment', $request->sentiment);
        }
        
        if ($request->filled('logged_by')) {
            $query->where('logged_by', $request->logged_by);
        }
        
        if ($request->filled('follow_up_required')) {
            $query->where('follow_up_required', true);
        }
        
        // Date range
        if ($request->filled('date_from')) {
            $query->where('interaction_date', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->where('interaction_date', '<=', $request->date_to);
        }
        
        // Sorting
        $sortBy = $request->get('sort_by', 'interaction_date');
        $sortDir = $request->get('sort_dir', 'desc');
        $query->orderBy($sortBy, $sortDir);
        
        $interactions = $query->paginate(20);
        $clients = Client::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        
        // Get statistics
        $totalInteractions = Interaction::count();
        $todayInteractions = Interaction::whereDate('interaction_date', today())->count();
        $thisWeekInteractions = Interaction::whereBetween('interaction_date', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $positiveInteractions = Interaction::where('sentiment', 'positive')->count();
        $negativeInteractions = Interaction::where('sentiment', 'negative')->count();
        $followUpRequired = Interaction::where('follow_up_required', true)->count();
        
        return view('interactions.index', compact(
            'interactions',
            'clients',
            'users',
            'totalInteractions',
            'todayInteractions',
            'thisWeekInteractions',
            'positiveInteractions',
            'negativeInteractions',
            'followUpRequired'
        ));
    }

    /**
     * Show the form for creating a new interaction.
     */
    public function create(Request $request)
    {
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        $commitments = Commitment::with('client')->whereIn('status', ['pending', 'in_progress'])->get();
        $preselectedClientId = $request->get('client_id');
        
        return view('interactions.create', compact('clients', 'commitments', 'preselectedClientId'));
    }

    /**
     * Store a newly created interaction.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'type' => 'required|in:call,email,meeting,support_ticket,chat,other',
            'interaction_date' => 'nullable|date',
            'duration_minutes' => 'nullable|integer|min:1',
            'summary' => 'required|string',
            'participants' => 'nullable|array',
            'response_time_hours' => 'nullable|numeric|min:0',
            'sentiment' => 'required|in:positive,neutral,negative,mixed',
            'follow_up_required' => 'boolean',
            'commitment_id' => 'nullable|exists:commitments,id',
            'user_id' => 'nullable|exists:users,id',
        ]);
        
        $date = $validated['interaction_date'] ?? now();
        $userId = $validated['user_id'] ?? auth()->id();
        
        $interactionData = [
            'client_id' => $validated['client_id'],
            'type' => $validated['type'],
            'interaction_date' => $date,
            'duration_minutes' => $validated['duration_minutes'] ?? null,
            'summary' => $validated['summary'],
            'participants' => $validated['participants'] ?? null,
            'response_time_hours' => $validated['response_time_hours'] ?? null,
            'sentiment' => $validated['sentiment'],
            'follow_up_required' => $validated['follow_up_required'] ?? false,
            'commitment_id' => $validated['commitment_id'] ?? null,
            'user_id' => $userId,
            'logged_by' => $userId,
        ];
        
        $interaction = Interaction::create($interactionData);
        
        // Update client's last interaction date
        $interaction->client->update([
            'last_interaction_at' => $date
        ]);
        
        return redirect()->route('interactions.index')
            ->with('success', 'Interaction logged successfully.');
    }

    /**
     * Display the specified interaction.
     */
    public function show(Interaction $interaction)
    {
        $interaction->load(['client', 'loggedBy', 'commitment']);
        
        return view('interactions.show', compact('interaction'));
    }

    /**
     * Show the form for editing the interaction.
     */
    public function edit(Interaction $interaction)
    {
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        $commitments = Commitment::with('client')->whereIn('status', ['pending', 'in_progress'])->get();
        
        return view('interactions.edit', compact('interaction', 'clients', 'commitments'));
    }

    /**
     * Update the specified interaction.
     */
    public function update(Request $request, Interaction $interaction)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'type' => 'required|in:call,email,meeting,support_ticket,chat,other',
            'interaction_date' => 'required|date',
            'duration_minutes' => 'nullable|integer|min:1',
            'summary' => 'required|string',
            'participants' => 'nullable|array',
            'response_time_hours' => 'nullable|numeric|min:0',
            'sentiment' => 'required|in:positive,neutral,negative,mixed',
            'follow_up_required' => 'boolean',
            'commitment_id' => 'nullable|exists:commitments,id',
        ]);
        
        $interaction->update($validated);
        
        return redirect()->route('interactions.show', $interaction)
            ->with('success', 'Interaction updated successfully.');
    }

    /**
     * Remove the specified interaction.
     */
    public function destroy(Interaction $interaction)
    {
        $interaction->delete();
        
        return redirect()->route('interactions.index')
            ->with('success', 'Interaction deleted successfully.');
    }
}
