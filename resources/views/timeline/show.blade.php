@extends('layouts.app')

@section('title', 'Client Timeline - ' . $client->name)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">{{ $client->name }} - Timeline</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">Activity history and events for this client</p>
        </div>
        <a href="{{ route('clients.show', $client) }}" class="text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">
            <i class="fas fa-arrow-left mr-2"></i>Back to Client
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        @if($events->isEmpty())
            <div class="text-center py-12 text-gray-500 dark:text-gray-400">
                <i class="fas fa-history text-5xl mb-4 opacity-50"></i>
                <p class="text-lg font-medium">No timeline activity yet</p>
                <p class="text-sm mt-2">Events will appear here as interactions, commitments, and health score changes occur.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($events as $event)
                    <div class="flex gap-4 p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                        <!-- Icon -->
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 rounded-full bg-{{ $event['color'] }}-100 dark:bg-{{ $event['color'] }}-900/30 flex items-center justify-center">
                                <i class="fas fa-{{ $event['icon'] }} text-{{ $event['color'] }}-600 dark:text-{{ $event['color'] }}-400"></i>
                            </div>
                        </div>
                        
                        <!-- Content -->
                        <div class="flex-1">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $event['title'] }}</h3>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                        {{ $event['date']->format('M d, Y') }} at {{ $event['date']->format('g:i A') }}
                                        @if(isset($event['user']))
                                            <span>by {{ $event['user'] }}</span>
                                        @endif
                                    </p>
                                </div>
                                
                                @if($event['type'] === 'commitment')
                                    <span class="text-xs px-2 py-1 rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                                        {{ $event['status'] }}
                                    </span>
                                @elseif($event['type'] === 'interaction' && isset($event['meta']['sentiment']))
                                    @php
                                        $sentimentColors = [
                                            'positive' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
                                            'neutral' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                                            'negative' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
                                        ];
                                    @endphp
                                    <span class="text-xs px-2 py-1 rounded {{ $sentimentColors[$event['meta']['sentiment']] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($event['meta']['sentiment']) }}
                                    </span>
                                @elseif($event['type'] === 'health_score' && isset($event['meta']['change']))
                                    @php
                                        $change = $event['meta']['change'];
                                        $changeClass = $change > 0 ? 'text-green-600 dark:text-green-400' : ($change < 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-600 dark:text-gray-400');
                                    @endphp
                                    <span class="text-xs font-medium {{ $changeClass }}">
                                        @if($change > 0)+@endif{{ $change }}
                                    </span>
                                @endif
                            </div>
                            
                            <p class="text-sm text-gray-700 dark:text-gray-300 mt-2">{{ $event['description'] }}</p>
                            
                            @if(isset($event['meta']))
                                <div class="mt-2 flex gap-3 text-xs text-gray-500 dark:text-gray-400">
                                    @if(isset($event['meta']['due_date']))
                                        <span>
                                            <i class="far fa-calendar mr-1"></i>
                                            Due: {{ \Carbon\Carbon::parse($event['meta']['due_date'])->format('M d, Y') }}
                                        </span>
                                    @endif
                                    @if(isset($event['meta']['priority']))
                                        <span>
                                            <i class="fas fa-flag mr-1"></i>
                                            Priority: {{ ucfirst($event['meta']['priority']) }}
                                        </span>
                                    @endif
                                    @if(isset($event['meta']['duration']) && $event['meta']['duration'])
                                        <span>
                                            <i class="far fa-clock mr-1"></i>
                                            {{ $event['meta']['duration'] }} min
                                        </span>
                                    @endif
                                    @if(isset($event['meta']['score']))
                                        <span>
                                            <i class="fas fa-heart mr-1"></i>
                                            Score: {{ $event['meta']['score'] }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
