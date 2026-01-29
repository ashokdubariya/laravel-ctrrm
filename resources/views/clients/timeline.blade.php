@extends('layouts.app')

@section('title', 'Client Timeline - ' . $client->name)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">{{ $client->name }} - Timeline</h1>
            <p class="text-gray-600 mt-1">Activity history for this client</p>
        </div>
        <a href="{{ route('clients.show', $client) }}" class="text-gray-600 hover:text-gray-900">Back to Client</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        @php
            // Combine all activities into one timeline
            $timeline = collect();
            
            // Add interactions
            foreach($client->interactions as $interaction) {
                $timeline->push([
                    'type' => 'interaction',
                    'date' => $interaction->interaction_date,
                    'title' => ucfirst(str_replace('_', ' ', $interaction->type)),
                    'description' => $interaction->summary,
                    'icon' => 'fa-comments',
                    'color' => 'blue',
                    'item' => $interaction
                ]);
            }
            
            // Add commitments
            foreach($client->commitments as $commitment) {
                $timeline->push([
                    'type' => 'commitment',
                    'date' => $commitment->created_at,
                    'title' => ucfirst(str_replace('_', ' ', $commitment->commitment_type)),
                    'description' => $commitment->description,
                    'icon' => 'fa-handshake',
                    'color' => 'green',
                    'item' => $commitment
                ]);
            }
            
            // Add health score changes
            foreach($client->healthScoreHistory as $history) {
                $change = $history->old_score ? ($history->new_score - $history->old_score) : 0;
                $timeline->push([
                    'type' => 'health_score',
                    'date' => $history->created_at,
                    'title' => 'Health Score Updated',
                    'description' => "Score changed to {$history->new_score}" . ($change ? " ({$change})" : ''),
                    'icon' => 'fa-heart',
                    'color' => $history->new_score >= 80 ? 'green' : ($history->new_score >= 60 ? 'blue' : 'red'),
                    'item' => $history
                ]);
            }
            
            // Sort by date descending
            $timeline = $timeline->sortByDesc('date');
        @endphp

        @forelse($timeline as $entry)
            <div class="flex gap-4 pb-6 {{ !$loop->last ? 'border-b' : '' }}">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-{{ $entry['color'] }}-100 rounded-full flex items-center justify-center">
                        <i class="fas {{ $entry['icon'] }} text-{{ $entry['color'] }}-600"></i>
                    </div>
                </div>
                
                <div class="flex-1">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-sm font-medium text-gray-900">{{ $entry['title'] }}</h3>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $entry['date']->format('M d, Y') }} at {{ $entry['date']->format('g:i A') }}
                            </p>
                        </div>
                        
                        @if($entry['type'] === 'interaction')
                            <a href="{{ route('interactions.show', $entry['item']) }}" class="text-xs text-indigo-600 hover:underline">
                                View Details
                            </a>
                        @elseif($entry['type'] === 'commitment')
                            <a href="{{ route('commitments.show', $entry['item']) }}" class="text-xs text-indigo-600 hover:underline">
                                View Details
                            </a>
                        @endif
                    </div>
                    
                    <p class="text-sm text-gray-700 mt-2">{{ $entry['description'] }}</p>
                    
                    @if($entry['type'] === 'commitment')
                        <div class="mt-2">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'in_progress' => 'bg-blue-100 text-blue-800',
                                    'completed_on_time' => 'bg-green-100 text-green-800',
                                    'completed_late' => 'bg-orange-100 text-orange-800',
                                    'missed' => 'bg-red-100 text-red-800',
                                ];
                            @endphp
                            <span class="text-xs px-2 py-1 rounded {{ $statusColors[$entry['item']->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst(str_replace('_', ' ', $entry['item']->status)) }}
                            </span>
                        </div>
                    @elseif($entry['type'] === 'interaction')
                        <div class="mt-2">
                            @php
                                $sentimentColors = [
                                    'positive' => 'bg-green-100 text-green-800',
                                    'neutral' => 'bg-gray-100 text-gray-800',
                                    'negative' => 'bg-red-100 text-red-800',
                                ];
                            @endphp
                            <span class="text-xs px-2 py-1 rounded {{ $sentimentColors[$entry['item']->sentiment] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($entry['item']->sentiment) }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-history text-4xl mb-3"></i>
                <p>No timeline activity yet</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
