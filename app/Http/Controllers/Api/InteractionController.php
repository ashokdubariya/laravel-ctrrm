<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Interaction;
use Illuminate\Http\Request;

class InteractionController extends Controller
{
    public function index()
    {
        $interactions = Interaction::with(['client', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json($interactions);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'type' => 'required|in:call,email,meeting,support_ticket,chat,other',
            'summary' => 'required|string|max:255',
            'details' => 'nullable|string',
            'sentiment' => 'required|in:positive,neutral,negative',
            'duration_minutes' => 'nullable|integer|min:0',
        ]);

        $validated['user_id'] = auth()->id();

        $interaction = Interaction::create($validated);

        return response()->json($interaction, 201);
    }

    public function show(Interaction $interaction)
    {
        $interaction->load(['client', 'user']);

        return response()->json($interaction);
    }

    public function update(Request $request, Interaction $interaction)
    {
        $validated = $request->validate([
            'type' => 'sometimes|required|in:call,email,meeting,support_ticket,chat,other',
            'summary' => 'sometimes|required|string|max:255',
            'details' => 'nullable|string',
            'sentiment' => 'sometimes|required|in:positive,neutral,negative',
            'duration_minutes' => 'nullable|integer|min:0',
        ]);

        $interaction->update($validated);

        return response()->json($interaction);
    }

    public function destroy(Interaction $interaction)
    {
        $interaction->delete();

        return response()->json(null, 204);
    }
}
