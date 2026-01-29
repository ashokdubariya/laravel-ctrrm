@extends('layouts.app')

@section('title', 'Clients')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Clients</h1>
            <p class="text-gray-600 mt-1">Manage your client relationships</p>
        </div>
        <a href="{{ route('clients.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
            <i class="fas fa-plus mr-2"></i>
            Add Client
        </a>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Clients</p>
                    <p class="text-2xl font-bold text-indigo-600 mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="p-3 bg-indigo-100 rounded-full">
                    <i class="fas fa-users text-indigo-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Active</p>
                    <p class="text-2xl font-bold text-green-600 mt-1">{{ $stats['active'] }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">At Risk</p>
                    <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $stats['at_risk'] }}</p>
                </div>
                <div class="p-3 bg-yellow-100 rounded-full">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Churned</p>
                    <p class="text-2xl font-bold text-red-600 mt-1">{{ $stats['churned'] }}</p>
                </div>
                <div class="p-3 bg-red-100 rounded-full">
                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" action="{{ route('clients.index') }}" id="filterForm">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search clients..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" onchange="document.getElementById('filterForm').submit()">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="at_risk" {{ request('status') == 'at_risk' ? 'selected' : '' }}>At Risk</option>
                        <option value="churned" {{ request('status') == 'churned' ? 'selected' : '' }}>Churned</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Health Score</label>
                    <select name="health_score" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" onchange="document.getElementById('filterForm').submit()">
                        <option value="">All Scores</option>
                        <option value="high" {{ request('health_score') == 'high' ? 'selected' : '' }}>High (80-100)</option>
                        <option value="medium" {{ request('health_score') == 'medium' ? 'selected' : '' }}>Medium (50-79)</option>
                        <option value="low" {{ request('health_score') == 'low' ? 'selected' : '' }}>Low (0-49)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                    <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" onchange="document.getElementById('filterForm').submit()">
                        <option value="health_score" {{ request('sort') == 'health_score' ? 'selected' : '' }}>Health Score</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name</option>
                        <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Date Added</option>
                        <option value="last_interaction" {{ request('sort') == 'last_interaction' ? 'selected' : '' }}>Last Interaction</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">&nbsp;</label>
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 flex-1">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                        <a href="{{ route('clients.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 flex-1 text-center">
                            <i class="fas fa-redo mr-1"></i> Reset
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Pagination -->
    @if($clients->hasPages())
    <div class="bg-white rounded-lg shadow p-4">
        {{ $clients->links() }}
    </div>
    @endif

    <!-- Clients Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($clients as $client)
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-6">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-semibold text-lg mr-3">
                        {{ substr($client->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $client->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $client->company }}</p>
                    </div>
                </div>
                <x-health-score-badge :score="$client->health_score" />
            </div>

            <div class="space-y-2 mb-4">
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-envelope w-5"></i>
                    <span class="ml-2">{{ $client->email }}</span>
                </div>
                @if($client->phone)
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-phone w-5"></i>
                    <span class="ml-2">{{ $client->phone }}</span>
                </div>
                @endif
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-clock w-5"></i>
                    <span class="ml-2">Last contact: {{ $client->last_interaction_at?->diffForHumans() ?? 'Never' }}</span>
                </div>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                    @if($client->status === 'active') bg-green-100 text-green-800
                    @elseif($client->status === 'at_risk') bg-yellow-100 text-yellow-800
                    @elseif($client->status === 'churned') bg-red-100 text-red-800
                    @else bg-gray-100 text-gray-800
                    @endif">
                    {{ ucfirst($client->status) }}
                </span>
                <a href="{{ route('clients.show', $client) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                    View Details
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="text-center py-12 bg-white rounded-lg shadow">
                <i class="fas fa-users text-gray-400 text-5xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No clients found</h3>
                <p class="text-gray-600 mb-4">Get started by adding your first client</p>
                <a href="{{ route('clients.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    <i class="fas fa-plus mr-2"></i>
                    Add Client
                </a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($clients->hasPages())
    <div class="bg-white rounded-lg shadow p-4">
        {{ $clients->links() }}
    </div>
    @endif
</div>
@endsection
