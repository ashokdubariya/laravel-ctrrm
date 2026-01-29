@extends('layouts.app')

@section('title', 'Interaction Details')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('interactions.index') }}" class="text-indigo-600 hover:text-indigo-800 inline-flex items-center mb-2">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Interactions
            </a>
            <h1 class="text-3xl font-semibold text-gray-900">Interaction Details</h1>
            <p class="text-gray-600 mt-1">
                <a href="{{ route('clients.show', $interaction->client) }}" class="text-indigo-600 hover:text-indigo-800">
                    {{ $interaction->client->name ?? 'N/A' }}
                </a>
            </p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('interactions.edit', $interaction) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-edit mr-2"></i>
                Edit
            </a>
            <form method="POST" action="{{ route('interactions.destroy', $interaction) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this interaction?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i>
                    Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Details (Left 2/3) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Primary Details Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Interaction Information</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Client</label>
                        <p class="mt-1 text-lg text-gray-900">
                            <a href="{{ route('clients.show', $interaction->client) }}" class="text-indigo-600 hover:text-indigo-800">
                                {{ $interaction->client->name ?? 'N/A' }}
                            </a>
                        </p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Interaction Type</label>
                        <p class="mt-1">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                                <i class="fas fa-{{ $interaction->type === 'email' ? 'envelope' : ($interaction->type === 'call' ? 'phone' : ($interaction->type === 'meeting' ? 'users' : 'comment')) }} mr-2"></i>
                                {{ ucfirst(str_replace('_', ' ', $interaction->type)) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Interaction Date</label>
                        <p class="mt-1 text-lg text-gray-900">{{ $interaction->interaction_date?->format('F j, Y') ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-500">{{ $interaction->interaction_date?->diffForHumans() }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Sentiment</label>
                        <p class="mt-1">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                @if($interaction->sentiment === 'positive') bg-green-100 text-green-800
                                @elseif($interaction->sentiment === 'negative') bg-red-100 text-red-800
                                @elseif($interaction->sentiment === 'mixed') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                <i class="fas fa-{{ $interaction->sentiment === 'positive' ? 'smile' : ($interaction->sentiment === 'negative' ? 'frown' : 'meh') }} mr-2"></i>
                                {{ ucfirst($interaction->sentiment) }}
                            </span>
                        </p>
                    </div>
                    @if($interaction->duration_minutes)
                    <div>
                        <label class="text-sm font-medium text-gray-500">Duration</label>
                        <p class="mt-1 text-lg text-gray-900">{{ $interaction->duration_minutes }} minutes</p>
                    </div>
                    @endif
                    @if($interaction->response_time_hours)
                    <div>
                        <label class="text-sm font-medium text-gray-500">Response Time</label>
                        <p class="mt-1 text-lg text-gray-900">{{ $interaction->response_time_hours }} hours</p>
                    </div>
                    @endif
                    <div>
                        <label class="text-sm font-medium text-gray-500">Logged By</label>
                        <p class="mt-1 text-lg text-gray-900">{{ $interaction->logger->name ?? 'System' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Logged At</label>
                        <p class="mt-1 text-lg text-gray-900">{{ $interaction->created_at->format('F j, Y g:i A') }}</p>
                        <p class="text-sm text-gray-500">{{ $interaction->created_at->diffForHumans() }}</p>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-200">
                    <label class="text-sm font-medium text-gray-500">Summary</label>
                    <p class="mt-2 text-gray-900">{{ $interaction->summary }}</p>
                </div>

                @if($interaction->notes)
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <label class="text-sm font-medium text-gray-500">Notes</label>
                        <p class="mt-2 text-gray-900 whitespace-pre-wrap">{{ $interaction->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar (Right 1/3) -->
        <div class="space-y-6">
            <!-- Client Quick Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Client Information</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">Company</p>
                        <p class="font-medium text-gray-900">{{ $interaction->client->company ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="font-medium text-gray-900">{{ $interaction->client->email }}</p>
                    </div>
                    @if($interaction->client->phone)
                    <div>
                        <p class="text-sm text-gray-500">Phone</p>
                        <p class="font-medium text-gray-900">{{ $interaction->client->phone }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-500">Health Score</p>
                        <x-health-score-badge :score="$interaction->client->health_score" />
                    </div>
                    <div class="pt-3 border-t">
                        <a href="{{ route('clients.show', $interaction->client) }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-100 text-indigo-700 rounded-lg hover:bg-indigo-200 transition">
                            View Full Client Profile
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Metadata -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Metadata</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Created:</span>
                        <span class="text-gray-900">{{ $interaction->created_at->format('M d, Y g:i A') }}</span>
                    </div>
                    @if($interaction->updated_at != $interaction->created_at)
                    <div class="flex justify-between">
                        <span class="text-gray-500">Last Updated:</span>
                        <span class="text-gray-900">{{ $interaction->updated_at->format('M d, Y g:i A') }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-gray-500">ID:</span>
                        <span class="text-gray-900 font-mono">#{{ $interaction->id }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
