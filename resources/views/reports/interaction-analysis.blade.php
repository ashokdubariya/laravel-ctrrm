@extends('layouts.app')

@section('title', 'Interaction Analysis Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Interaction Analysis Report</h1>
        <a href="{{ route('reports.index') }}" class="text-gray-600 hover:text-gray-900">Back to Reports</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-semibold">Time Period</h2>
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

        <div class="grid grid-cols-4 gap-4 mb-8">
            <div class="bg-blue-50 rounded-lg p-4">
                <p class="text-sm text-blue-600 font-medium">Total</p>
                <p class="text-2xl font-semibold text-blue-900 mt-2">{{ $stats->total }}</p>
            </div>
            <div class="bg-green-50 rounded-lg p-4">
                <p class="text-sm text-green-600 font-medium">Positive</p>
                <p class="text-2xl font-semibold text-green-900 mt-2">{{ $stats->positive }}</p>
                <p class="text-xs text-green-600 mt-1">{{ $stats->total > 0 ? round(($stats->positive / $stats->total) * 100, 1) : 0 }}%</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-600 font-medium">Neutral</p>
                <p class="text-2xl font-semibold text-gray-900 mt-2">{{ $stats->neutral }}</p>
                <p class="text-xs text-gray-600 mt-1">{{ $stats->total > 0 ? round(($stats->neutral / $stats->total) * 100, 1) : 0 }}%</p>
            </div>
            <div class="bg-red-50 rounded-lg p-4">
                <p class="text-sm text-red-600 font-medium">Negative</p>
                <p class="text-2xl font-semibold text-red-900 mt-2">{{ $stats->negative }}</p>
                <p class="text-xs text-red-600 mt-1">{{ $stats->total > 0 ? round(($stats->negative / $stats->total) * 100, 1) : 0 }}%</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-8">
            <div>
                <h3 class="text-lg font-semibold mb-4">By Type</h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    @forelse($byType as $type)
                        <div class="flex justify-between items-center py-2 border-b last:border-0">
                            <span class="text-sm">{{ ucfirst(str_replace('_', ' ', $type->type)) }}</span>
                            <span class="text-sm font-medium">{{ $type->count }}</span>
                        </div>
                    @empty
                        <p class="text-gray-400 text-sm">No data available</p>
                    @endforelse
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-4">Top 10 Clients by Interactions</h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    @forelse($byClient as $client)
                        <div class="py-2 border-b last:border-0">
                            <div class="flex justify-between items-center">
                                <a href="{{ route('clients.show', $client->client_id) }}" class="text-sm text-indigo-600 hover:underline">
                                    {{ $client->client->name ?? 'Unknown' }}
                                </a>
                                <span class="text-sm font-medium">{{ $client->count }}</span>
                            </div>
                            @if($client->avg_response_time)
                                <div class="text-xs text-gray-600 mt-1">
                                    Avg response: {{ round($client->avg_response_time, 1) }}h
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-400 text-sm">No data available</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div>
            <h3 class="text-lg font-semibold mb-4">Interaction Timeline</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                @forelse($timeline as $day)
                    <div class="flex items-center py-2 border-b last:border-0">
                        <span class="text-sm w-32">{{ \Carbon\Carbon::parse($day->date)->format('M d, Y') }}</span>
                        <div class="flex-1 mx-4">
                            <div class="bg-blue-200 h-4 rounded" style="width: {{ ($day->count / $timeline->max('count')) * 100 }}%"></div>
                        </div>
                        <span class="text-sm font-medium w-12 text-right">{{ $day->count }}</span>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm">No data available</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
