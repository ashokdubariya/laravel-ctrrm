@extends('layouts.app')

@section('title', 'Health Trend - ' . $client->company_name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900 dark:text-gray-100">Health Score Trend</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $client->company_name }}</p>
        </div>
        <a href="{{ route('reports.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300">
            <i class="fas fa-arrow-left mr-2"></i>Back to Reports
        </a>
    </div>

    <!-- Current Health Score Card -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Current Health Score</h2>
                <p class="text-4xl font-semibold mt-2 
                    @if($client->health_score >= 80) text-green-600 dark:text-green-400
                    @elseif($client->health_score >= 60) text-blue-600 dark:text-blue-400
                    @elseif($client->health_score >= 40) text-yellow-600 dark:text-yellow-400
                    @else text-red-600 dark:text-red-400
                    @endif">
                    {{ $client->health_score ?? 'N/A' }}
                </p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600 dark:text-gray-400">Last Updated</p>
                <p class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ $client->updated_at->diffForHumans() }}
                </p>
            </div>
        </div>
    </div>

    <!-- Health Score History -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Score History (Last 30 Days)</h2>
        </div>

        @if($history->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Score</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Change</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Factors</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($history as $record)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-gray-100">{{ $record->created_at->format('M d, Y') }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $record->created_at->format('g:i A') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-lg font-semibold 
                                @if($record->score >= 80) text-green-600 dark:text-green-400
                                @elseif($record->score >= 60) text-blue-600 dark:text-blue-400
                                @elseif($record->score >= 40) text-yellow-600 dark:text-yellow-400
                                @else text-red-600 dark:text-red-400
                                @endif">
                                {{ $record->score }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $change = $record->score - $record->previous_score;
                            @endphp
                            @if($change > 0)
                                <span class="inline-flex items-center text-green-600 dark:text-green-400">
                                    <i class="fas fa-arrow-up mr-1"></i>
                                    +{{ $change }}
                                </span>
                            @elseif($change < 0)
                                <span class="inline-flex items-center text-red-600 dark:text-red-400">
                                    <i class="fas fa-arrow-down mr-1"></i>
                                    {{ $change }}
                                </span>
                            @else
                                <span class="text-gray-500 dark:text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-xs space-y-1">
                                @if(is_array($record->factors))
                                    @foreach($record->factors as $key => $value)
                                        <div class="flex justify-between">
                                            <span class="text-gray-600 dark:text-gray-400">{{ ucwords(str_replace('_', ' ', $key)) }}:</span>
                                            <span class="font-medium text-gray-900 dark:text-gray-100">{{ $value }}</span>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="px-6 py-12 text-center">
            <i class="fas fa-chart-line text-gray-400 text-5xl mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">No health score history available</p>
            <p class="text-sm text-gray-400 dark:text-gray-500 mt-2">History will appear here as scores are calculated</p>
        </div>
        @endif
    </div>

    <!-- Score Breakdown -->
    @if($history->count() > 0 && $history->first()->factors)
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Latest Score Breakdown</h2>
        <div class="space-y-4">
            @foreach($history->first()->factors as $key => $value)
            <div>
                <div class="flex justify-between mb-1">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ ucwords(str_replace('_', ' ', $key)) }}</span>
                    <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $value }}</span>
                </div>
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                    <div class="h-2.5 rounded-full 
                        @if($value >= 80) bg-green-600
                        @elseif($value >= 60) bg-blue-600
                        @elseif($value >= 40) bg-yellow-600
                        @else bg-red-600
                        @endif" 
                        style="width: {{ $value }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
