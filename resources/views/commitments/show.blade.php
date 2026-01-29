@extends('layouts.app')

@section('title', 'Commitment Details')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">{{ $commitment->title }}</h1>
            <p class="text-gray-600 mt-1">Commitment Details</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('commitments.edit', $commitment) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-edit mr-2"></i>
                Edit
            </a>
            <form method="POST" action="{{ route('commitments.destroy', $commitment) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this commitment?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i>
                    Delete
                </button>
            </form>
            <a href="{{ route('commitments.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                Back to List
            </a>
        </div>
    </div>

    <!-- Details Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-4">
                <div>
                    <label class="text-sm font-medium text-gray-500">Client</label>
                    <p class="mt-1 text-lg text-gray-900">{{ $commitment->client->name ?? 'N/A' }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-500">Owner</label>
                    <p class="mt-1 text-lg text-gray-900">{{ $commitment->owner->name ?? 'N/A' }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-500">Type</label>
                    <p class="mt-1 text-lg text-gray-900">{{ ucfirst(str_replace('_', ' ', $commitment->commitment_type)) }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-500">Priority</label>
                    @php
                        $priorityColors = [
                            'critical' => 'text-red-600',
                            'high' => 'text-orange-600',
                            'medium' => 'text-yellow-600',
                            'low' => 'text-green-600',
                        ];
                    @endphp
                    <p class="mt-1 text-lg font-semibold {{ $priorityColors[$commitment->priority] ?? 'text-gray-900' }}">
                        {{ ucfirst($commitment->priority) }}
                    </p>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-4">
                <div>
                    <label class="text-sm font-medium text-gray-500">Status</label>
                    @php
                        $statusColors = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'in_progress' => 'bg-blue-100 text-blue-800',
                            'completed_on_time' => 'bg-green-100 text-green-800',
                            'completed_late' => 'bg-green-100 text-green-800',
                            'missed' => 'bg-red-100 text-red-800',
                            'cancelled' => 'bg-gray-100 text-gray-800',
                        ];
                    @endphp
                    <p class="mt-1">
                        <span class="inline-block px-3 py-1 text-sm rounded-full {{ $statusColors[$commitment->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst(str_replace('_', ' ', $commitment->status)) }}
                        </span>
                    </p>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-500">Due Date</label>
                    <p class="mt-1 text-lg text-gray-900">
                        {{ $commitment->due_date?->format('F j, Y') ?? 'N/A' }}
                        @if($commitment->isOverdue())
                            <span class="ml-2 text-sm text-red-600 font-medium">(Overdue)</span>
                        @endif
                    </p>
                </div>

                @if($commitment->completed_at)
                    <div>
                        <label class="text-sm font-medium text-gray-500">Completed At</label>
                        <p class="mt-1 text-lg text-gray-900">{{ $commitment->completed_at->format('F j, Y g:i A') }}</p>
                    </div>
                @endif

                @if($commitment->delay_days)
                    <div>
                        <label class="text-sm font-medium text-gray-500">Delay Days</label>
                        <p class="mt-1 text-lg text-red-600">{{ $commitment->delay_days }} days</p>
                    </div>
                @endif
            </div>
        </div>

        @if($commitment->description)
            <div class="mt-6 pt-6 border-t border-gray-200">
                <label class="text-sm font-medium text-gray-500">Description</label>
                <p class="mt-2 text-gray-900 whitespace-pre-wrap">{{ $commitment->description }}</p>
            </div>
        @endif

        @if($commitment->tags && count($commitment->tags) > 0)
            <div class="mt-6 pt-6 border-t border-gray-200">
                <label class="text-sm font-medium text-gray-500">Tags</label>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach($commitment->tags as $tag)
                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mt-6 pt-6 border-t border-gray-200 text-sm text-gray-500">
            <p>Created {{ $commitment->created_at->diffForHumans() }} by {{ $commitment->creator->name ?? 'System' }}</p>
            @if($commitment->updated_at != $commitment->created_at)
                <p class="mt-1">Last updated {{ $commitment->updated_at->diffForHumans() }}</p>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    @if(!in_array($commitment->status, ['completed_on_time', 'completed_late', 'missed', 'cancelled']))
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="flex space-x-3">
                <form method="POST" action="{{ route('commitments.complete', $commitment) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-check mr-2"></i>
                        Mark as Complete
                    </button>
                </form>

                <form method="POST" action="{{ route('commitments.miss', $commitment) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        <i class="fas fa-times mr-2"></i>
                        Mark as Missed
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
