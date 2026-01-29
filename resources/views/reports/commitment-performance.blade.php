@extends('layouts.app')

@section('title', 'Commitment Performance Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Commitment Performance Report</h1>
        <a href="{{ route('reports.index') }}" class="text-gray-600 hover:text-gray-900">Back to Reports</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-lg font-semibold">Commitment Performance & Completion Rate</h2>
                <p class="text-sm text-gray-600 mt-1">Track commitment fulfillment metrics</p>
            </div>
            <form method="GET" class="flex space-x-2">
                <select name="days" class="px-3 py-2 border rounded-lg" onchange="this.form.submit()">
                    <option value="7" {{ $days == 7 ? 'selected' : '' }}>Last 7 days</option>
                    <option value="14" {{ $days == 14 ? 'selected' : '' }}>Last 14 days</option>
                    <option value="30" {{ $days == 30 ? 'selected' : '' }}>Last 30 days</option>
                    <option value="60" {{ $days == 60 ? 'selected' : '' }}>Last 60 days</option>
                    <option value="90" {{ $days == 90 ? 'selected' : '' }}>Last 90 days</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-5 gap-4 mb-8">
            <div class="bg-blue-50 rounded-lg p-4">
                <p class="text-sm text-blue-600 font-medium">Total Commitments</p>
                <p class="text-2xl font-semibold text-blue-900 mt-2">{{ $stats->total }}</p>
            </div>
            <div class="bg-green-50 rounded-lg p-4">
                <p class="text-sm text-green-600 font-medium">Completion Rate</p>
                <p class="text-2xl font-semibold text-green-900 mt-2">{{ $stats->total > 0 ? round((($stats->on_time + $stats->late) / $stats->total) * 100, 1) : 0 }}%</p>
                <p class="text-xs text-green-600 mt-1">{{ $stats->on_time + $stats->late }} completed</p>
            </div>
            <div class="bg-yellow-50 rounded-lg p-4">
                <p class="text-sm text-yellow-600 font-medium">On-Time Rate</p>
                <p class="text-2xl font-semibold text-yellow-900 mt-2">{{ $stats->total > 0 ? round(($stats->on_time / $stats->total) * 100, 1) : 0 }}%</p>
                <p class="text-xs text-yellow-600 mt-1">{{ $stats->on_time }} on time</p>
            </div>
            <div class="bg-red-50 rounded-lg p-4">
                <p class="text-sm text-red-600 font-medium">Missed</p>
                <p class="text-2xl font-semibold text-red-900 mt-2">{{ $stats->missed }}</p>
                <p class="text-xs text-red-600 mt-1">{{ $stats->total > 0 ? round(($stats->missed / $stats->total) * 100, 1) : 0 }}%</p>
            </div>
            <div class="bg-orange-50 rounded-lg p-4">
                <p class="text-sm text-orange-600 font-medium">Overdue</p>
                <p class="text-2xl font-semibold text-orange-900 mt-2">{{ $stats->overdue }}</p>
                <p class="text-xs text-orange-600 mt-1">Avg delay: {{ round($stats->avg_delay ?? 0, 1) }} days</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-8">
            <div>
                <h3 class="text-lg font-semibold mb-4">By Type</h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    @forelse($byType as $type)
                        <div class="flex justify-between items-center py-2 border-b last:border-0">
                            <span class="text-sm">{{ ucfirst(str_replace('_', ' ', $type->commitment_type)) }}</span>
                            <span class="text-sm font-medium">{{ $type->count }}</span>
                        </div>
                    @empty
                        <p class="text-gray-400 text-sm">No data available</p>
                    @endforelse
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-4">Top 10 Clients by Commitments</h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    @forelse($byClient as $client)
                        <div class="py-2 border-b last:border-0">
                            <div class="flex justify-between items-center">
                                <a href="{{ route('clients.show', $client->client_id) }}" class="text-sm text-indigo-600 hover:underline">
                                    {{ $client->client->name ?? 'Unknown' }}
                                </a>
                                <span class="text-sm font-medium">{{ $client->total }}</span>
                            </div>
                            <div class="flex gap-4 text-xs text-gray-600 mt-1">
                                <span class="text-green-600">On time: {{ $client->on_time }}</span>
                                <span class="text-red-600">Missed: {{ $client->missed }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-400 text-sm">No data available</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
