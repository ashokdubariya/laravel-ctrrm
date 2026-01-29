<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commitment;
use Illuminate\Http\Request;

class CommitmentController extends Controller
{
    public function index()
    {
        $commitments = Commitment::with(['client', 'creator'])
            ->orderBy('due_date', 'asc')
            ->paginate(15);

        return response()->json($commitments);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'priority' => 'required|in:low,medium,high,critical',
            'type' => 'required|in:feature,bugfix,support,meeting,other',
        ]);

        $validated['created_by'] = auth()->id();

        $commitment = Commitment::create($validated);

        return response()->json($commitment, 201);
    }

    public function show(Commitment $commitment)
    {
        $commitment->load(['client', 'creator', 'completer']);

        return response()->json($commitment);
    }

    public function update(Request $request, Commitment $commitment)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'sometimes|required|date',
            'priority' => 'sometimes|required|in:low,medium,high,critical',
            'type' => 'sometimes|required|in:feature,bugfix,support,meeting,other',
            'status' => 'sometimes|required|in:pending,completed,missed',
        ]);

        $commitment->update($validated);

        return response()->json($commitment);
    }

    public function destroy(Commitment $commitment)
    {
        $commitment->delete();

        return response()->json(null, 204);
    }

    public function complete(Commitment $commitment)
    {
        $commitment->update([
            'status' => 'completed',
            'completed_at' => now(),
            'completed_by' => auth()->id(),
        ]);

        return response()->json($commitment);
    }

    public function miss(Commitment $commitment)
    {
        $commitment->update([
            'status' => 'missed',
        ]);

        return response()->json($commitment);
    }

    public function overdue()
    {
        $commitments = Commitment::where('status', 'pending')
            ->where('due_date', '<', now())
            ->with(['client', 'creator'])
            ->orderBy('due_date', 'asc')
            ->get();

        return response()->json($commitments);
    }

    public function dueSoon()
    {
        $commitments = Commitment::where('status', 'pending')
            ->whereBetween('due_date', [now(), now()->addDays(7)])
            ->with(['client', 'creator'])
            ->orderBy('due_date', 'asc')
            ->get();

        return response()->json($commitments);
    }
}
