@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Dashboard</h1>
        <p class="text-gray-600">Welcome back, {{ auth()->user()->name }} · {{ now()->format('l, F j, Y') }}</p>
    </div>

    <!-- Primary Stats Grid - 6 Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <!-- Total Clients -->
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-gray-600 uppercase">Total Clients</p>
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-semibold text-gray-900">{{ $totalClients }}</p>
            <p class="text-xs text-green-600 mt-1">
                <i class="fas fa-check-circle"></i> {{ $activeClients }} active
            </p>
        </div>

        <!-- At Risk Clients -->
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-gray-600 uppercase">At Risk</p>
                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-semibold text-red-600">{{ $atRiskClients }}</p>
            <p class="text-xs text-gray-500 mt-1">
                Requires attention
            </p>
        </div>

        <!-- Avg Health Score -->
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-gray-600 uppercase">Avg Health</p>
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-heartbeat text-purple-600 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-semibold 
                {{ $avgHealthScore >= 80 ? 'text-green-600' : ($avgHealthScore >= 60 ? 'text-yellow-600' : 'text-red-600') }}">
                {{ $avgHealthScore }}%
            </p>
            <div class="w-full bg-gray-200 rounded-full h-1.5 mt-2">
                <div class="bg-purple-600 h-1.5 rounded-full" style="width: {{ $avgHealthScore }}%"></div>
            </div>
        </div>

        <!-- Active Alerts -->
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-gray-600 uppercase">Active Alerts</p>
                <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-bell text-yellow-600 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-semibold text-gray-900">{{ $activeAlerts }}</p>
            <p class="text-xs text-gray-500 mt-1">
                {{ $totalAlerts }} total alerts
            </p>
        </div>

        <!-- Commitments -->
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-gray-600 uppercase">Commitments</p>
                <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-tasks text-indigo-600 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-semibold text-gray-900">{{ $inProgressCommitments }}</p>
            <p class="text-xs text-gray-500 mt-1">
                {{ $overdueCommitments }} overdue
            </p>
        </div>

        <!-- Interactions (30 days) -->
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-gray-600 uppercase">Interactions</p>
                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-comments text-green-600 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-semibold text-gray-900">{{ $last30DaysInteractions }}</p>
            <p class="text-xs text-gray-500 mt-1">
                Last 30 days
            </p>
        </div>
    </div>

    <!-- Quick Stats Grid - Commitment & Sentiment-->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Commitment Success Rate -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Commitment Performance (30 Days)</h2>
                <a href="{{ route('commitments.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">View All</a>
            </div>
            @if($completedCommitments && $completedCommitments->total > 0)
                <div class="space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-gray-600">On Time</span>
                            <span class="text-sm font-semibold text-green-600">{{ $completedCommitments->on_time }} ({{ round(($completedCommitments->on_time / $completedCommitments->total) * 100) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ ($completedCommitments->on_time / $completedCommitments->total) * 100 }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-gray-600">Late</span>
                            <span class="text-sm font-semibold text-yellow-600">{{ $completedCommitments->late }} ({{ round(($completedCommitments->late / $completedCommitments->total) * 100) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-yellow-600 h-2 rounded-full" style="width: {{ ($completedCommitments->late / $completedCommitments->total) * 100 }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-gray-600">Missed</span>
                            <span class="text-sm font-semibold text-red-600">{{ $completedCommitments->missed }} ({{ round(($completedCommitments->missed / $completedCommitments->total) * 100) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-red-600 h-2 rounded-full" style="width: {{ ($completedCommitments->missed / $completedCommitments->total) * 100 }}%"></div>
                        </div>
                    </div>
                    <div class="pt-4 border-t">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">Success Rate</span>
                            <span class="text-xl font-bold text-green-600">{{ round(($completedCommitments->on_time / $completedCommitments->total) * 100) }}%</span>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-tasks text-3xl mb-2"></i>
                    <p>No completed commitments in the last 30 days</p>
                </div>
            @endif
        </div>

        <!-- Sentiment Analysis -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Interaction Sentiment (30 Days)</h2>
                <a href="{{ route('interactions.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">View All</a>
            </div>
            @if($sentimentStats && $sentimentStats->total > 0)
                <div class="space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-gray-600 flex items-center">
                                <i class="fas fa-smile text-green-600 mr-2"></i> Positive
                            </span>
                            <span class="text-sm font-semibold text-green-600">{{ $sentimentStats->positive }} ({{ round(($sentimentStats->positive / $sentimentStats->total) * 100) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ ($sentimentStats->positive / $sentimentStats->total) * 100 }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-gray-600 flex items-center">
                                <i class="fas fa-meh text-gray-600 mr-2"></i> Neutral
                            </span>
                            <span class="text-sm font-semibold text-gray-600">{{ $sentimentStats->neutral }} ({{ round(($sentimentStats->neutral / $sentimentStats->total) * 100) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gray-600 h-2 rounded-full" style="width: {{ ($sentimentStats->neutral / $sentimentStats->total) * 100 }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-gray-600 flex items-center">
                                <i class="fas fa-frown text-red-600 mr-2"></i> Negative
                            </span>
                            <span class="text-sm font-semibold text-red-600">{{ $sentimentStats->negative }} ({{ round(($sentimentStats->negative / $sentimentStats->total) * 100) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-red-600 h-2 rounded-full" style="width: {{ ($sentimentStats->negative / $sentimentStats->total) * 100 }}%"></div>
                        </div>
                    </div>
                    <div class="pt-4 border-t">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">Total Interactions</span>
                            <span class="text-xl font-bold text-indigo-600">{{ $sentimentStats->total }}</span>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-comments text-3xl mb-2"></i>
                    <p>No interactions in the last 30 days</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Health Score & Client Status Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Health Score Distribution -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Health Score Distribution</h2>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-green-600 mr-2"></div>
                        <span class="text-sm text-gray-700">Excellent (80-100)</span>
                    </div>
                    <span class="text-sm font-semibold">{{ $healthScoreDistribution['excellent'] }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-yellow-600 mr-2"></div>
                        <span class="text-sm text-gray-700">Good (60-79)</span>
                    </div>
                    <span class="text-sm font-semibold">{{ $healthScoreDistribution['good'] }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-orange-600 mr-2"></div>
                        <span class="text-sm text-gray-700">Fair (40-59)</span>
                    </div>
                    <span class="text-sm font-semibold">{{ $healthScoreDistribution['fair'] }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-red-600 mr-2"></div>
                        <span class="text-sm text-gray-700">Poor (0-39)</span>
                    </div>
                    <span class="text-sm font-semibold">{{ $healthScoreDistribution['poor'] }}</span>
                </div>
            </div>
        </div>

        <!-- Client Status Distribution -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Client Status Breakdown</h2>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-green-600 mr-2"></div>
                        <span class="text-sm text-gray-700">Active</span>
                    </div>
                    <span class="text-sm font-semibold">{{ $clientStatusDistribution['active'] }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-red-600 mr-2"></div>
                        <span class="text-sm text-gray-700">At Risk</span>
                    </div>
                    <span class="text-sm font-semibold">{{ $clientStatusDistribution['at_risk'] }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-gray-600 mr-2"></div>
                        <span class="text-sm text-gray-700">Paused</span>
                    </div>
                    <span class="text-sm font-semibold">{{ $clientStatusDistribution['paused'] }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-black mr-2"></div>
                        <span class="text-sm text-gray-700">Churned</span>
                    </div>
                    <span class="text-sm font-semibold">{{ $clientStatusDistribution['churned'] }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-blue-600 mr-2"></div>
                        <span class="text-sm text-gray-700">Won Back</span>
                    </div>
                    <span class="text-sm font-semibold">{{ $clientStatusDistribution['won_back'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts, Top Performers & At Risk Clients -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Alerts -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Recent Alerts</h2>
                <a href="{{ route('alerts.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">View All</a>
            </div>
            <div class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                @forelse($unreadAlerts as $alert)
                    <div class="p-3 hover:bg-gray-50 cursor-pointer">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                @if($alert->severity === 'critical')
                                    <i class="fas fa-exclamation-circle text-red-600"></i>
                                @elseif($alert->severity === 'warning')
                                    <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                                @else
                                    <i class="fas fa-info-circle text-blue-600"></i>
                                @endif
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $alert->title }}</p>
                                <p class="text-xs text-gray-500">{{ $alert->client->name }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $alert->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-gray-500">
                        <i class="fas fa-check-circle text-3xl mb-2"></i>
                        <p>No unread alerts</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Top Performing Clients -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Top Performers</h2>
                <a href="{{ route('clients.index', ['health_min' => 80]) }}" class="text-sm text-indigo-600 hover:text-indigo-800">View All</a>
            </div>
            <div class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                @forelse($topPerformingClients as $client)
                    <a href="{{ route('clients.show', $client) }}" class="block p-3 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $client->name }}</p>
                                <p class="text-xs text-gray-500">{{ $client->owner->name }}</p>
                            </div>
                            <div class="ml-2">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i> {{ $client->health_score }}%
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="p-6 text-center text-gray-500">
                        <i class="fas fa-star text-3xl mb-2"></i>
                        <p>No clients with score ≥80</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Clients at Risk -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Clients at Risk</h2>
                <a href="{{ route('clients.index', ['health_max' => 69]) }}" class="text-sm text-indigo-600 hover:text-indigo-800">View All</a>
            </div>
            <div class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                @forelse($clientsAtRisk as $client)
                    <a href="{{ route('clients.show', $client) }}" class="block p-3 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $client->name }}</p>
                                <p class="text-xs text-gray-500">{{ $client->owner->name }}</p>
                            </div>
                            <div class="ml-2">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                    {{ $client->health_score >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800' }}">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> {{ $client->health_score }}%
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="p-6 text-center text-gray-500">
                        <i class="fas fa-smile text-3xl mb-2"></i>
                        <p>All clients are healthy!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Upcoming Commitments & Recent Interactions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Upcoming Commitments -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Upcoming Commitments</h2>
                <a href="{{ route('commitments.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">View All</a>
            </div>
            <div class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                @forelse($upcomingCommitments->take(5) as $commitment)
                    <a href="{{ route('commitments.show', $commitment) }}" class="block p-3 hover:bg-gray-50">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $commitment->title }}</p>
                                <p class="text-xs text-gray-500">{{ $commitment->client->name }}</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    <i class="far fa-calendar mr-1"></i>{{ $commitment->due_date->format('M d, Y') }}
                                    @if($commitment->due_date->isToday())
                                        <span class="text-red-600 font-semibold ml-1">Today!</span>
                                    @elseif($commitment->due_date->isTomorrow())
                                        <span class="text-yellow-600 font-semibold ml-1">Tomorrow</span>
                                    @else
                                        ({{ $commitment->due_date->diffForHumans() }})
                                    @endif
                                </p>
                            </div>
                            @if(isset($commitment->priority))
                            <span class="ml-2 px-2 py-1 text-xs font-semibold rounded-full
                                {{ $commitment->priority === 'critical' ? 'bg-red-100 text-red-800' : 
                                   ($commitment->priority === 'high' ? 'bg-orange-100 text-orange-800' : 
                                   ($commitment->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800')) }}">
                                {{ ucfirst($commitment->priority) }}
                            </span>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="p-6 text-center text-gray-500">
                        <i class="fas fa-tasks text-3xl mb-2"></i>
                        <p>No upcoming commitments</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Interactions -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Recent Interactions</h2>
                <a href="{{ route('interactions.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">View All</a>
            </div>
            <div class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                @forelse($recentInteractions->take(5) as $interaction)
                    <a href="{{ route('interactions.show', $interaction) }}" class="block p-3 hover:bg-gray-50">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                @if($interaction->sentiment === 'positive')
                                    <i class="fas fa-smile text-green-600"></i>
                                @elseif($interaction->sentiment === 'negative')
                                    <i class="fas fa-frown text-red-600"></i>
                                @else
                                    <i class="fas fa-meh text-gray-600"></i>
                                @endif
                            </div>
                            <div class="ml-3 flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-900">{{ $interaction->client->name }}</p>
                                    <span class="text-xs text-gray-400">{{ $interaction->interaction_date->diffForHumans() }}</span>
                                </div>
                                <p class="text-xs text-gray-600 mt-1">{{ Str::limit($interaction->summary ?? 'No summary', 60) }}</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ ucfirst($interaction->type) }}
                                    </span>
                                    @if($interaction->duration_minutes)
                                    <span class="text-xs text-gray-500">
                                        <i class="far fa-clock mr-1"></i>{{ $interaction->duration_minutes }}m
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="p-6 text-center text-gray-500">
                        <i class="fas fa-comments text-3xl mb-2"></i>
                        <p>No recent interactions</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Team Activity (Admin/Manager only) -->
    @if($teamActivity && $teamActivity->count() > 0)
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Team Activity (Last 30 Days)</h2>
            <a href="{{ route('users.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Manage Team</a>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach($teamActivity as $member)
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-center mb-3">
                        <x-user-avatar :name="$member->name" size="sm" />
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">{{ $member->name }}</p>
                            <p class="text-xs text-gray-500">{{ ucfirst($member->role) }}</p>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-600">Interactions</span>
                            <span class="font-semibold text-indigo-600">{{ $member->interactions_count }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-600">Commitments</span>
                            <span class="font-semibold text-indigo-600">{{ $member->commitments_count }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
