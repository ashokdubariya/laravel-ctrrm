<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    /**
     * Display a listing of alerts.
     */
    public function index(Request $request)
    {
        $query = Alert::with('client');
        
        // Get counts for stats
        $allCount = Alert::count();
        $criticalCount = Alert::where('severity', 'critical')->count();
        $warningCount = Alert::where('severity', 'warning')->count();
        $infoCount = Alert::where('severity', 'info')->count();
        $unreadCount = Alert::where('is_read', false)->count();
        $acknowledgedCount = Alert::whereNotNull('acknowledged_at')->count();
        
        // Filters
        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }
        
        if ($request->filled('alert_type')) {
            $query->where('alert_type', $request->alert_type);
        }
        
        if ($request->filled('is_read')) {
            $query->where('is_read', $request->boolean('is_read'));
        }
        
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }
        
        // Default: order by severity then date
        $query->orderByRaw("FIELD(severity, 'critical', 'warning', 'info')")
              ->latest();
        
        $alerts = $query->paginate(20);
        
        return view('alerts.index', compact(
            'alerts',
            'allCount',
            'criticalCount',
            'warningCount',
            'infoCount',
            'unreadCount',
            'acknowledgedCount'
        ));
    }

    /**
     * Acknowledge an alert.
     */
    public function acknowledge(Alert $alert)
    {
        $alert->update([
            'acknowledged_at' => now(),
            'acknowledged_by' => auth()->id(),
            'is_read' => true,
        ]);
        
        return back()->with('success', 'Alert acknowledged.');
    }

    /**
     * Dismiss an alert.
     */
    public function dismiss(Alert $alert)
    {
        $alert->update(['is_read' => true]);
        
        return back()->with('success', 'Alert dismissed.');
    }

    /**
     * Mark all alerts as read.
     */
    public function markAllRead()
    {
        Alert::where('is_read', false)->update(['is_read' => true]);
        
        return back()->with('success', 'All alerts marked as read.');
    }
    
    /**
     * Display unread alerts only.
     */
    public function unread(Request $request)
    {
        $query = Alert::with('client')
            ->where('is_read', false);
        
        // Filters
        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }
        
        if ($request->filled('alert_type')) {
            $query->where('alert_type', $request->alert_type);
        }
        
        // Order by severity then date
        $query->orderByRaw("FIELD(severity, 'critical', 'warning', 'info')")
              ->latest();
        
        $alerts = $query->paginate(20);
        
        return view('alerts.index', compact('alerts'));
    }
}
