<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index()
    {
        $alerts = Alert::with(['client'])
            ->where('acknowledged', false)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json($alerts);
    }

    public function acknowledge(Alert $alert)
    {
        $alert->update([
            'acknowledged' => true,
            'acknowledged_at' => now(),
            'acknowledged_by' => auth()->id(),
        ]);

        return response()->json($alert);
    }

    public function markAllRead()
    {
        Alert::where('acknowledged', false)
            ->update([
                'acknowledged' => true,
                'acknowledged_at' => now(),
                'acknowledged_by' => auth()->id(),
            ]);

        return response()->json(['message' => 'All alerts marked as read']);
    }
}
