<?php

namespace App\Http\Controllers;

use App\Models\Commitment;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;

class CommitmentController extends Controller
{
    /**
     * Display a listing of commitments.
     */
    public function index(Request $request)
    {
        $query = Commitment::with(['client', 'owner']);
        
        // Filters
        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }
        
        if ($request->filled('owner_id')) {
            $query->where('owner_id', $request->owner_id);
        }
        
        if ($request->filled('commitment_type')) {
            $query->where('commitment_type', $request->commitment_type);
        }
        
        if ($request->filled('impact_level')) {
            $query->where('impact_level', $request->impact_level);
        }
        
        // Date filters
        if ($request->filled('overdue')) {
            $query->whereIn('status', ['pending', 'in_progress'])
                  ->where('due_date', '<', now());
        }
        
        if ($request->filled('due_soon')) {
            $query->whereIn('status', ['pending', 'in_progress'])
                  ->whereBetween('due_date', [now(), now()->addDays(7)]);
        }
        
        // Sorting
        $sortBy = $request->get('sort_by', 'due_date');
        $sortDir = $request->get('sort_dir', 'asc');
        $query->orderBy($sortBy, $sortDir);
        
        $commitments = $query->paginate(20);
        $clients = Client::orderBy('name')->get();
        $owners = User::orderBy('name')->get();
        
        return view('commitments.index', compact('commitments', 'clients', 'owners'));
    }

    /**
     * Show the form for creating a new commitment.
     */
    public function create(Request $request)
    {
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        $owners = User::where('status', 'active')->orderBy('name')->get();
        $preselectedClientId = $request->get('client_id');
        
        return view('commitments.create', compact('clients', 'owners', 'preselectedClientId'));
    }

    /**
     * Store a newly created commitment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'owner_id' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required_without:commitment_type|in:delivery,support,meeting,documentation,review,feature,custom',
            'commitment_type' => 'required_without:type|in:delivery,support,meeting,documentation,review,feature,custom',
            'due_date' => 'required|date',
            'priority' => 'required_without:impact_level|in:low,medium,high,critical',
            'impact_level' => 'required_without:priority|in:low,medium,high,critical',
            'tags' => 'nullable',
        ]);
        
        // Convert tags to array if it's a string (comma-separated)
        if (isset($validated['tags']) && is_string($validated['tags'])) {
            $validated['tags'] = array_filter(array_map('trim', explode(',', $validated['tags'])));
        }
        
        // Support both old and new field names for backward compatibility
        $type = $validated['type'] ?? $validated['commitment_type'] ?? 'delivery';
        $priority = $validated['priority'] ?? null;
        $impactLevel = $validated['impact_level'] ?? null;
        
        // If priority is provided, use it; otherwise use impact_level as priority
        if (!$priority && $impactLevel) {
            $priority = $impactLevel;
        } elseif (!$priority) {
            $priority = 'medium';
        }
        
        // Map simplified names to database columns
        $commitmentData = [
            'client_id' => $validated['client_id'],
            'owner_id' => $validated['owner_id'] ?? auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'commitment_type' => $type,
            'due_date' => $validated['due_date'],
            'priority' => $priority,
            'impact_level' => $impactLevel ?? $this->mapPriorityToImpact($priority),
            'tags' => $validated['tags'] ?? null,
            'created_by' => auth()->id(),
            'status' => 'pending',
        ];
        
        $commitment = Commitment::create($commitmentData);
        
        return redirect()->route('commitments.index')
            ->with('success', 'Commitment created successfully.');
    }
    
    /**
     * Map priority to impact level for backward compatibility.
     */
    private function mapPriorityToImpact(string $priority): string
    {
        return match($priority) {
            'critical' => 'high',
            'high' => 'high',
            'medium' => 'medium',
            'low' => 'low',
            default => 'medium'
        };
    }

    /**
     * Display the specified commitment.
     */
    public function show(Commitment $commitment)
    {
        $commitment->load(['client', 'owner', 'creator']);
        
        return view('commitments.show', compact('commitment'));
    }

    /**
     * Show the form for editing the commitment.
     */
    public function edit(Commitment $commitment)
    {
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        $owners = User::where('status', 'active')->orderBy('name')->get();
        
        return view('commitments.edit', compact('commitment', 'clients', 'owners'));
    }

    /**
     * Update the specified commitment.
     */
    public function update(Request $request, Commitment $commitment)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'owner_id' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'commitment_type' => 'required|in:delivery,support,meeting,documentation,review,feature,custom',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,in_progress,completed_on_time,completed_late,missed,cancelled',
            'priority' => 'required|in:low,medium,high,critical',
            'tags' => 'nullable',
        ]);
        
        // Convert tags to array if it's a string (comma-separated)
        if (isset($validated['tags']) && is_string($validated['tags'])) {
            $validated['tags'] = array_filter(array_map('trim', explode(',', $validated['tags'])));
        }
        
        // Map simplified names to database columns
        $commitmentData = [
            'client_id' => $validated['client_id'],
            'owner_id' => $validated['owner_id'] ?? $commitment->owner_id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'commitment_type' => $validated['commitment_type'],
            'due_date' => $validated['due_date'],
            'status' => $validated['status'],
            'priority' => $validated['priority'],
            'impact_level' => $this->mapPriorityToImpact($validated['priority']),
            'tags' => $validated['tags'] ?? null,
        ];
        
        // Track completion
        if ($validated['status'] === 'completed_on_time' || $validated['status'] === 'completed_late') {
            if (!$commitment->completed_at) {
                $commitmentData['completed_at'] = now();
                $commitmentData['completed_by'] = auth()->id();
            }
        }
        
        $commitment->update($commitmentData);
        
        return redirect()->route('commitments.index')
            ->with('success', 'Commitment updated successfully.');
    }

    /**
     * Mark commitment as complete.
     */
    public function complete(Commitment $commitment)
    {
        $commitment->markCompleted();
        
        return back()->with('success', 'Commitment marked as completed.');
    }

    /**
     * Mark commitment as missed.
     */
    public function miss(Commitment $commitment)
    {
        $commitment->markMissed();
        
        return back()->with('success', 'Commitment marked as missed.');
    }
    
    /**
     * Show overdue commitments.
     */
    public function overdue()
    {
        $commitments = Commitment::with(['client', 'owner'])
            ->where('due_date', '<', now())
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderBy('due_date')
            ->paginate(20);
        
        $clients = Client::orderBy('name')->get();
        $owners = User::orderBy('name')->get();
            
        return view('commitments.index', compact('commitments', 'clients', 'owners'));
    }
    
    /**
     * Show due soon commitments (next 7 days).
     */
    public function dueSoon()
    {
        $commitments = Commitment::with(['client', 'owner'])
            ->whereBetween('due_date', [now(), now()->addDays(7)])
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderBy('due_date')
            ->paginate(20);
        
        $clients = Client::orderBy('name')->get();
        $owners = User::orderBy('name')->get();
            
        return view('commitments.index', compact('commitments', 'clients', 'owners'));
    }

    /**
     * Remove the specified commitment.
     */
    public function destroy(Commitment $commitment)
    {
        $commitment->delete();
        
        return redirect()->route('commitments.index')
            ->with('success', 'Commitment deleted successfully.');
    }
}
