@extends('layouts.app')

@section('title', 'Health Scores')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Client Health Scores</h1>
            <p class="text-gray-600 mt-1">Monitor relationship health metrics</p>
        </div>
    </div>

    <!-- Score Distribution Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Excellent (80-100)</p>
                    <p class="text-2xl font-semibold text-green-600">{{ $clients->where('health_score', '>=', 80)->count() }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-heart text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Good (60-79)</p>
                    <p class="text-2xl font-semibold text-blue-600">{{ $clients->whereBetween('health_score', [60, 79])->count() }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-thumbs-up text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Fair (40-59)</p>
                    <p class="text-2xl font-semibold text-yellow-600">{{ $clients->whereBetween('health_score', [40, 59])->count() }}</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <i class="fas fa-exclamation-circle text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Poor (0-39)</p>
                    <p class="text-2xl font-semibold text-red-600">{{ $clients->where('health_score', '<', 40)->count() }}</p>
                </div>
                <div class="bg-red-100 p-3 rounded-lg">
                    <i class="fas fa-heartbeat text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Score Range</label>
                <select name="score_range" class="w-full px-3 py-2 border rounded-lg" onchange="this.form.submit()">
                    <option value="">All Scores</option>
                    <option value="excellent" {{ request('score_range') == 'excellent' ? 'selected' : '' }}>Excellent (80-100)</option>
                    <option value="good" {{ request('score_range') == 'good' ? 'selected' : '' }}>Good (60-79)</option>
                    <option value="fair" {{ request('score_range') == 'fair' ? 'selected' : '' }}>Fair (40-59)</option>
                    <option value="poor" {{ request('score_range') == 'poor' ? 'selected' : '' }}>Poor (0-39)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                <select name="sort_dir" class="w-full px-3 py-2 border rounded-lg" onchange="this.form.submit()">
                    <option value="desc" {{ request('sort_dir') == 'desc' ? 'selected' : '' }}>Highest First</option>
                    <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>Lowest First</option>
                </select>
            </div>
            <div class="flex items-end">
                <a href="{{ route('health-scores.index') }}" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                    <i class="fas fa-redo mr-1"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Clients Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <!-- Pagination -->
        @if($clients->hasPages())
            <div class="bg-white border-b p-4">
                {{ $clients->links() }}
            </div>
        @endif

        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Health Score</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Owner</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Last Calculated</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($clients as $client)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $client->name }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                                    @php
                                        $score = $client->health_score ?? 0;
                                        $color = $score >= 80 ? 'bg-green-500' : ($score >= 60 ? 'bg-blue-500' : ($score >= 40 ? 'bg-yellow-500' : 'bg-red-500'));
                                    @endphp
                                    <div class="{{ $color }} h-2 rounded-full" style="width: {{ $score }}%"></div>
                                </div>
                                <span class="text-sm font-semibold">{{ $score }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusColors = [
                                    'active' => 'bg-green-100 text-green-800',
                                    'at_risk' => 'bg-yellow-100 text-yellow-800',
                                    'churned' => 'bg-red-100 text-red-800',
                                    'inactive' => 'bg-gray-100 text-gray-800',
                                ];
                            @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $statusColors[$client->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($client->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $client->owner->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-sm">{{ $client->health_score_last_calculated_at?->diffForHumans() ?? 'Never' }}</td>
                        <td class="px-6 py-4 text-right text-sm">
                            <a href="{{ route('clients.show', $client) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">No clients found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <!-- Pagination -->
        @if($clients->hasPages())
            <div class="bg-white border-t p-4">
                {{ $clients->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
