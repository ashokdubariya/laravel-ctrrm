<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

/**
 * ActivityLogController
 * 
 * Displays audit trail of all system activities.
 * CODECANYON REQUIREMENT: Essential for SaaS compliance.
 */
class ActivityLogController extends Controller
{
    /**
     * Display activity log with filters.
     */
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')
            ->where('tenant_id', auth()->user()->tenant_id)
            ->latest();

        // Filter by action type
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by entity type
        if ($request->filled('entity_type')) {
            $query->where('entity_type', 'like', '%' . $request->entity_type . '%');
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(50);
        
        // Get unique actions for filter dropdown
        $actions = ActivityLog::where('tenant_id', auth()->user()->tenant_id)
            ->distinct()
            ->pluck('action');
        
        // Get stats
        $totalLogs = ActivityLog::where('tenant_id', auth()->user()->tenant_id)->count();
        $todayLogs = ActivityLog::where('tenant_id', auth()->user()->tenant_id)
            ->whereDate('created_at', today())
            ->count();
        $createdActions = ActivityLog::where('tenant_id', auth()->user()->tenant_id)
            ->where('action', 'created')
            ->count();
        $updatedActions = ActivityLog::where('tenant_id', auth()->user()->tenant_id)
            ->where('action', 'updated')
            ->count();
        $deletedActions = ActivityLog::where('tenant_id', auth()->user()->tenant_id)
            ->where('action', 'deleted')
            ->count();

        return view('activity-logs.index', compact(
            'logs',
            'actions',
            'totalLogs',
            'todayLogs',
            'createdActions',
            'updatedActions',
            'deletedActions'
        ));
    }

    /**
     * Show detailed view of single activity log.
     */
    public function show(ActivityLog $activityLog)
    {
        $this->authorize('view', $activityLog);

        return view('activity-logs.show', compact('activityLog'));
    }
}
