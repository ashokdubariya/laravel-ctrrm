@extends('layouts.app')

@section('title', 'Alerts')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Alerts</h1>
            <p class="text-gray-600 mt-1">Monitor critical client relationship issues and system notifications</p>
        </div>
        @if($unreadCount > 0)
        <form action="{{ route('alerts.mark-all-read') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-check-double mr-2"></i>
                Mark All Read
            </button>
        </form>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Alerts -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Alerts</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $allCount }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-bell text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Critical Alerts -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Critical</p>
                    <p class="text-3xl font-bold text-red-600 mt-2">{{ $criticalCount }}</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Warning Alerts -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Warnings</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $warningCount }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-circle text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Unread Alerts -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Unread</p>
                    <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $unreadCount }}</p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-envelope text-indigo-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" action="{{ route('alerts.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Severity</label>
                <select name="severity" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">All Severities</option>
                    <option value="critical" {{ request('severity') == 'critical' ? 'selected' : '' }}>Critical</option>
                    <option value="warning" {{ request('severity') == 'warning' ? 'selected' : '' }}>Warning</option>
                    <option value="info" {{ request('severity') == 'info' ? 'selected' : '' }}>Info</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="is_read" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">All Status</option>
                    <option value="0" {{ request('is_read') === '0' ? 'selected' : '' }}>Unread</option>
                    <option value="1" {{ request('is_read') === '1' ? 'selected' : '' }}>Read</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                <select name="alert_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">All Types</option>
                    <option value="health_score_drop" {{ request('alert_type') == 'health_score_drop' ? 'selected' : '' }}>Health Score Drop</option>
                    <option value="missed_commitment" {{ request('alert_type') == 'missed_commitment' ? 'selected' : '' }}>Missed Commitment</option>
                    <option value="no_interaction" {{ request('alert_type') == 'no_interaction' ? 'selected' : '' }}>No Interaction</option>
                    <option value="negative_sentiment" {{ request('alert_type') == 'negative_sentiment' ? 'selected' : '' }}>Negative Sentiment</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
                <a href="{{ route('alerts.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Alerts List -->
    <div class="bg-white rounded-lg shadow">
        <div class="divide-y divide-gray-200">
            @forelse($alerts as $alert)
            <div class="p-6 hover:bg-gray-50 transition {{ !$alert->is_read ? 'bg-indigo-50' : '' }}">
                <div class="flex items-start">
                    <!-- Icon -->
                    <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center mr-4
                        @if($alert->severity === 'critical') bg-red-100
                        @elseif($alert->severity === 'warning') bg-yellow-100
                        @else bg-blue-100
                        @endif">
                        <i class="fas fa-bell text-xl
                            @if($alert->severity === 'critical') text-red-600
                            @elseif($alert->severity === 'warning') text-yellow-600
                            @else text-blue-600
                            @endif"></i>
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $alert->message }}</h3>
                                    @if(!$alert->is_read)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-100 text-indigo-800">
                                            New
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-user-circle mr-1"></i>
                                    <a href="{{ route('clients.show', $alert->client) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                                        {{ $alert->client->name }}
                                    </a>
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ $alert->created_at->diffForHumans() }}
                                    @if($alert->acknowledged_at)
                                        <i class="fas fa-check text-green-600 mr-1"></i>
                                        <span class="text-green-600">Acknowledged</span>
                                    @endif
                                </p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium ml-4
                                @if($alert->severity === 'critical') bg-red-100 text-red-800
                                @elseif($alert->severity === 'warning') bg-yellow-100 text-yellow-800
                                @else bg-blue-100 text-blue-800
                                @endif">
                                <i class="fas fa-circle text-xs mr-1.5"></i>
                                {{ ucfirst($alert->severity) }}
                            </span>
                        </div>

                        @if($alert->metadata && is_array($alert->metadata))
                        <div class="bg-gray-50 rounded-lg p-3 mb-3">
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                @foreach($alert->metadata as $key => $value)
                                <div>
                                    <p class="text-xs font-medium text-gray-500 uppercase">{{ str_replace('_', ' ', $key) }}</p>
                                    <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ is_array($value) ? json_encode($value) : $value }}</p>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex items-center space-x-4">
                            @if(!$alert->is_read)
                            <form action="{{ route('alerts.acknowledge', $alert) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center text-sm text-green-600 hover:text-green-800 font-medium">
                                    <i class="fas fa-check-circle mr-1.5"></i>
                                    Acknowledge
                                </button>
                            </form>
                            <form action="{{ route('alerts.dismiss', $alert) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-800 font-medium">
                                    <i class="fas fa-times-circle mr-1.5"></i>
                                    Dismiss
                                </button>
                            </form>
                            @endif
                            <a href="{{ route('clients.show', $alert->client) }}" class="inline-flex items-center text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                                <i class="fas fa-arrow-right mr-1.5"></i>
                                View Client
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-bell-slash text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No alerts found</h3>
                <p class="text-gray-600">All clear! No active alerts at the moment.</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($alerts->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            {{ $alerts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
