@extends('layouts.app')

@section('title', $client->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-start">
        <div>
            <a href="{{ route('clients.index') }}" class="text-indigo-600 hover:text-indigo-800 inline-flex items-center mb-2">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Clients
            </a>
            <div class="flex items-center">
                <h1 class="text-3xl font-semibold text-gray-900">{{ $client->name }}</h1>
                <x-health-score-badge :score="$client->health_score" class="ml-4" />
            </div>
            <p class="text-gray-600 mt-1">{{ $client->company }}</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('clients.edit', $client) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-edit mr-2"></i>
                Edit
            </a>
            <form method="POST" action="{{ route('clients.destroy', $client) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this client? This action cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i>
                    Delete
                </button>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Commitments</p>
                    <p class="text-2xl font-semibold text-blue-600 mt-1">{{ $client->commitments_count ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-handshake text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Interactions</p>
                    <p class="text-2xl font-semibold text-green-600 mt-1">{{ $client->interactions_count ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-comments text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Active Alerts</p>
                    <p class="text-2xl font-semibold text-yellow-600 mt-1">{{ $client->alerts()->where('is_read', false)->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-bell text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Last Contact</p>
                    <p class="text-lg font-semibold text-purple-600 mt-1">{{ $client->last_interaction_at?->diffForHumans() ?? 'Never' }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-clock text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column (2/3) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Timeline -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">Timeline</h2>
                </div>
                <div class="p-6">
                    @forelse(($client->timelineEvents ?? []) as $event)
                    <div class="flex mb-6 last:mb-0">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-{{ $event->color }}-100 flex items-center justify-center mr-4">
                            <i class="fas fa-{{ $event->icon }} text-{{ $event->color }}-600"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-1">
                                <h4 class="font-semibold text-gray-900">{{ $event->title }}</h4>
                                <span class="text-sm text-gray-500">{{ $event->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-gray-600">{{ $event->description }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-8">No timeline events yet</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Commitments -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-gray-900">Recent Commitments</h2>
                    <a href="{{ route('commitments.create', ['client_id' => $client->id]) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                        <i class="fas fa-plus mr-1"></i>
                        Add Commitment
                    </a>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($client->commitments()->latest()->take(5)->get() as $commitment)
                    <a href="{{ route('commitments.show', $commitment) }}" class="block p-4 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900">{{ $commitment->title }}</h4>
                                <p class="text-sm text-gray-600 mt-1">
                                    <i class="fas fa-calendar mr-1"></i>
                                    Due: {{ $commitment->due_date->format('M d, Y') }}
                                    @if($commitment->isOverdue() && !in_array($commitment->status, ['completed_on_time', 'completed_late', 'missed']))
                                        <span class="text-red-600 font-medium">(Overdue)</span>
                                    @endif
                                </p>
                                @if($commitment->description)
                                <p class="text-sm text-gray-500 mt-1">{{ Str::limit($commitment->description, 100) }}</p>
                                @endif
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if(in_array($commitment->status, ['completed_on_time', 'completed_late'])) bg-green-100 text-green-800
                                @elseif($commitment->status === 'missed') bg-red-100 text-red-800
                                @elseif($commitment->status === 'in_progress') bg-blue-100 text-blue-800
                                @elseif($commitment->isOverdue()) bg-orange-100 text-orange-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $commitment->status)) }}
                            </span>
                        </div>
                    </a>
                    @empty
                    <p class="text-gray-500 text-center py-8">No commitments yet</p>
                    @endforelse
                </div>
                @if($client->commitments_count > 5)
                <div class="p-4 bg-gray-50 text-center">
                    <a href="{{ route('commitments.index', ['client_id' => $client->id]) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                        View All {{ $client->commitments_count }} Commitments
                    </a>
                </div>
                @endif
            </div>

            <!-- Recent Interactions -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-gray-900">Recent Interactions</h2>
                    <a href="{{ route('interactions.create', ['client_id' => $client->id]) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                        <i class="fas fa-plus mr-1"></i>
                        Log Interaction
                    </a>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($client->interactions()->latest('interaction_date')->take(5)->get() as $interaction)
                    <a href="{{ route('interactions.show', $interaction) }}" class="block p-4 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <h4 class="font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $interaction->type)) }}</h4>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                        @if($interaction->sentiment === 'positive') bg-green-100 text-green-800
                                        @elseif($interaction->sentiment === 'negative') bg-red-100 text-red-800
                                        @elseif($interaction->sentiment === 'mixed') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($interaction->sentiment) }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">
                                    <i class="fas fa-calendar mr-1"></i>
                                    {{ $interaction->interaction_date->format('M d, Y') }}
                                    <span class="text-gray-500">{{ $interaction->interaction_date->diffForHumans() }}</span>
                                </p>
                                <p class="text-sm text-gray-700 mt-1">{{ Str::limit($interaction->summary, 120) }}</p>
                                @if($interaction->duration_minutes)
                                <p class="text-xs text-gray-500 mt-1">
                                    <i class="fas fa-clock mr-1"></i>
                                    Duration: {{ $interaction->duration_minutes }} minutes
                                </p>
                                @endif
                            </div>
                        </div>
                    </a>
                    @empty
                    <p class="text-gray-500 text-center py-8">No interactions logged yet</p>
                    @endforelse
                </div>
                @if($client->interactions_count > 5)
                <div class="p-4 bg-gray-50 text-center">
                    <a href="{{ route('interactions.index', ['client_id' => $client->id]) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                        View All {{ $client->interactions_count }} Interactions
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Right Column (1/3) -->
        <div class="space-y-6">
            <!-- Client Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Client Information</h2>
                <div class="space-y-3">
                    @if($client->company_name || $client->company)
                    <div>
                        <p class="text-sm text-gray-600">Company</p>
                        <p class="font-medium text-gray-900">{{ $client->company_name ?? $client->company }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="font-medium text-gray-900">
                            <a href="mailto:{{ $client->email }}" class="text-indigo-600 hover:text-indigo-800">
                                {{ $client->email }}
                            </a>
                        </p>
                    </div>
                    @if($client->phone || $client->primary_contact_phone)
                    <div>
                        <p class="text-sm text-gray-600">Phone</p>
                        <p class="font-medium text-gray-900">
                            <a href="tel:{{ $client->phone ?? $client->primary_contact_phone }}" class="text-indigo-600 hover:text-indigo-800">
                                {{ $client->phone ?? $client->primary_contact_phone }}
                            </a>
                        </p>
                    </div>
                    @endif
                    @if($client->primary_contact_name)
                    <div>
                        <p class="text-sm text-gray-600">Primary Contact</p>
                        <p class="font-medium text-gray-900">{{ $client->primary_contact_name }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($client->status === 'active') bg-green-100 text-green-800
                            @elseif($client->status === 'at_risk') bg-yellow-100 text-yellow-800
                            @elseif($client->status === 'churned') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst($client->status) }}
                        </span>
                    </div>
                    @if($client->tier)
                    <div>
                        <p class="text-sm text-gray-600">Tier</p>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($client->tier === 'platinum') bg-purple-100 text-purple-800
                            @elseif($client->tier === 'gold') bg-yellow-100 text-yellow-800
                            @elseif($client->tier === 'silver') bg-gray-100 text-gray-800
                            @else bg-blue-100 text-blue-800
                            @endif">
                            {{ ucfirst($client->tier) }}
                        </span>
                    </div>
                    @endif
                    @if($client->owner)
                    <div>
                        <p class="text-sm text-gray-600">Account Owner</p>
                        <p class="font-medium text-gray-900">{{ $client->owner->name }}</p>
                    </div>
                    @endif
                    @if($client->engagement_type)
                    <div>
                        <p class="text-sm text-gray-600">Engagement Type</p>
                        <p class="font-medium text-gray-900">{{ ucfirst($client->engagement_type) }}</p>
                    </div>
                    @endif
                    @if($client->industry)
                    <div>
                        <p class="text-sm text-gray-600">Industry</p>
                        <p class="font-medium text-gray-900">{{ $client->industry }}</p>
                    </div>
                    @endif
                    @if($client->contract_value)
                    <div>
                        <p class="text-sm text-gray-600">Contract Value</p>
                        <p class="font-medium text-gray-900">${{ number_format($client->contract_value, 2) }}</p>
                    </div>
                    @endif
                    @if($client->relationship_start_date)
                    <div>
                        <p class="text-sm text-gray-600">Relationship Start</p>
                        <p class="font-medium text-gray-900">{{ $client->relationship_start_date->format('M d, Y') }}</p>
                        <p class="text-xs text-gray-500">{{ $client->relationship_start_date->diffForHumans() }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-600">Client Since</p>
                        <p class="font-medium text-gray-900">{{ $client->created_at->format('M d, Y') }}</p>
                        <p class="text-xs text-gray-500">{{ $client->created_at->diffForHumans() }}</p>
                    </div>
                </div>

                @if($client->notes)
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <p class="text-sm text-gray-600 mb-2">Notes</p>
                    <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ $client->notes }}</p>
                </div>
                @endif
            </div>

            <!-- Health Score Breakdown -->
            @if(isset($interactionStats) || isset($commitmentStats))
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Performance Metrics</h2>
                <div class="space-y-4">
                    @if(isset($commitmentStats))
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Commitment Success Rate</p>
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    @php
                                        $total = $commitmentStats->total ?? 0;
                                        $onTime = $commitmentStats->on_time ?? 0;
                                        $rate = $total > 0 ? round(($onTime / $total) * 100) : 0;
                                    @endphp
                                    <div class="bg-green-600 h-2 rounded-full" style="width: {{ $rate }}%"></div>
                                </div>
                            </div>
                            <span class="ml-3 text-sm font-medium text-gray-900">{{ $rate }}%</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">{{ $onTime }} of {{ $total }} completed on time</p>
                    </div>
                    @endif
                    
                    @if(isset($interactionStats))
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Sentiment Distribution</p>
                        <div class="space-y-1">
                            @php
                                $total = $interactionStats->total ?? 0;
                                $positive = $interactionStats->positive_count ?? 0;
                                $negative = $interactionStats->negative_count ?? 0;
                                $posRate = $total > 0 ? round(($positive / $total) * 100) : 0;
                                $negRate = $total > 0 ? round(($negative / $total) * 100) : 0;
                            @endphp
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-green-600"><i class="fas fa-smile mr-1"></i> Positive</span>
                                <span class="font-medium">{{ $posRate }}%</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-red-600"><i class="fas fa-frown mr-1"></i> Negative</span>
                                <span class="font-medium">{{ $negRate }}%</span>
                            </div>
                        </div>
                    </div>
                    
                    @if($interactionStats->avg_response_time)
                    <div>
                        <p class="text-sm text-gray-600">Avg Response Time</p>
                        <p class="text-lg font-medium text-gray-900">{{ round($interactionStats->avg_response_time, 1) }} hours</p>
                    </div>
                    @endif
                    @endif
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h2>
                <div class="space-y-2">
                    <a href="{{ route('interactions.create', ['client_id' => $client->id]) }}" class="w-full flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg transition">
                        <i class="fas fa-comment mr-2 text-indigo-600"></i>
                        Log Interaction
                    </a>
                    <a href="{{ route('commitments.create', ['client_id' => $client->id]) }}" class="w-full flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg transition">
                        <i class="fas fa-handshake mr-2 text-indigo-600"></i>
                        Add Commitment
                    </a>
                    <a href="mailto:{{ $client->email }}" class="w-full flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg transition">
                        <i class="fas fa-envelope mr-2 text-indigo-600"></i>
                        Send Email
                    </a>
                    <a href="tel:{{ $client->phone }}" class="w-full flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg transition">
                        <i class="fas fa-phone mr-2 text-indigo-600"></i>
                        Call Client
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
