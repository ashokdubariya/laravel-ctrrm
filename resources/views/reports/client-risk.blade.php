@extends('layouts.app')

@section('title', 'Client Risk Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Client Risk Report</h1>
        <a href="{{ route('reports.index') }}" class="text-gray-600 hover:text-gray-900">Back to Reports</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="mb-6">
            <h2 class="text-lg font-semibold mb-2">At-Risk Clients</h2>
            <p class="text-gray-600 text-sm">Clients with health scores below 40 or marked as at-risk/churned</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Health Score</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Owner</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Last Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($riskClients as $client)
                        <tr class="{{ $client->health_score < 30 ? 'bg-red-50' : ($client->health_score < 40 ? 'bg-orange-50' : '') }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('clients.show', $client) }}" class="text-indigo-600 hover:underline font-medium">
                                    {{ $client->name }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <span class="text-sm font-medium">{{ $client->health_score }}</span>
                                    <div class="ml-2 w-20 bg-gray-200 rounded-full h-2">
                                        @php
                                            $scoreColor = $client->health_score >= 40 ? 'bg-yellow-500' : 
                                                        ($client->health_score >= 30 ? 'bg-orange-500' : 'bg-red-500');
                                        @endphp
                                        <div class="{{ $scoreColor }} h-2 rounded-full" style="width: {{ $client->health_score }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'active' => 'bg-green-100 text-green-800',
                                        'paused' => 'bg-yellow-100 text-yellow-800',
                                        'at_risk' => 'bg-orange-100 text-orange-800',
                                        'churned' => 'bg-red-100 text-red-800',
                                        'won_back' => 'bg-blue-100 text-blue-800',
                                        'inactive' => 'bg-gray-100 text-gray-800',
                                    ];
                                @endphp
                                <span class="px-2 py-1 text-xs rounded-full {{ $statusColors[$client->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst(str_replace('_', ' ', $client->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                {{ $client->owner->name ?? 'Unassigned' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $client->last_interaction_date?->diffForHumans() ?? 'Never' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <a href="{{ route('clients.show', $client) }}" class="text-indigo-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-green-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p>No at-risk clients found - Great job!</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($riskClients->count() > 0)
            <div class="mt-6 flex justify-end">
                <a href="{{ route('reports.client-risk.export') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Export Report
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
