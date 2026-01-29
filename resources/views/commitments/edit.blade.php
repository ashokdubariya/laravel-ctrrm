@extends('layouts.app')

@section('title', 'Edit Commitment')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Edit Commitment</h1>
            <p class="text-gray-600 mt-1">Update commitment details</p>
        </div>
        <a href="{{ route('commitments.show', $commitment) }}" class="text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Commitment
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('commitments.update', $commitment) }}">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Title *</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $commitment->title) }}" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('title') border-red-500 @enderror">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Client -->
                <div>
                    <label for="client_id" class="block text-sm font-medium text-gray-700">Client *</label>
                    <select name="client_id" id="client_id" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('client_id') border-red-500 @enderror">
                        <option value="">Select a client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id', $commitment->client_id) == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Owner -->
                <div>
                    <label for="owner_id" class="block text-sm font-medium text-gray-700">Owner</label>
                    <select name="owner_id" id="owner_id"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('owner_id') border-red-500 @enderror">
                        <option value="">Select owner</option>
                        @foreach($owners as $owner)
                            <option value="{{ $owner->id }}" {{ old('owner_id', $commitment->owner_id) == $owner->id ? 'selected' : '' }}>
                                {{ $owner->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('owner_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Type, Priority and Status -->
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label for="commitment_type" class="block text-sm font-medium text-gray-700">Type *</label>
                        <select name="commitment_type" id="commitment_type" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="delivery" {{ old('commitment_type', $commitment->commitment_type) == 'delivery' ? 'selected' : '' }}>Delivery</option>
                            <option value="support" {{ old('commitment_type', $commitment->commitment_type) == 'support' ? 'selected' : '' }}>Support</option>
                            <option value="meeting" {{ old('commitment_type', $commitment->commitment_type) == 'meeting' ? 'selected' : '' }}>Meeting</option>
                            <option value="documentation" {{ old('commitment_type', $commitment->commitment_type) == 'documentation' ? 'selected' : '' }}>Documentation</option>
                            <option value="review" {{ old('commitment_type', $commitment->commitment_type) == 'review' ? 'selected' : '' }}>Review</option>
                            <option value="feature" {{ old('commitment_type', $commitment->commitment_type) == 'feature' ? 'selected' : '' }}>Feature</option>
                            <option value="custom" {{ old('commitment_type', $commitment->commitment_type) == 'custom' ? 'selected' : '' }}>Custom</option>
                        </select>
                    </div>

                    <div>
                        <label for="priority" class="block text-sm font-medium text-gray-700">Priority *</label>
                        <select name="priority" id="priority" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="low" {{ old('priority', $commitment->priority) == 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ old('priority', $commitment->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ old('priority', $commitment->priority) == 'high' ? 'selected' : '' }}>High</option>
                            <option value="critical" {{ old('priority', $commitment->priority) == 'critical' ? 'selected' : '' }}>Critical</option>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                        <select name="status" id="status" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="pending" {{ old('status', $commitment->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ old('status', $commitment->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed_on_time" {{ old('status', $commitment->status) == 'completed_on_time' ? 'selected' : '' }}>Completed On Time</option>
                            <option value="completed_late" {{ old('status', $commitment->status) == 'completed_late' ? 'selected' : '' }}>Completed Late</option>
                            <option value="missed" {{ old('status', $commitment->status) == 'missed' ? 'selected' : '' }}>Missed</option>
                            <option value="cancelled" {{ old('status', $commitment->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                </div>

                <!-- Due Date -->
                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700">Due Date *</label>
                    <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $commitment->due_date?->format('Y-m-d')) }}" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="description" rows="4"
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('description', $commitment->description) }}</textarea>
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-6 flex justify-between">
                <div>
                    <button type="button" onclick="if(confirm('Are you sure you want to delete this commitment?')) { document.getElementById('delete-form').submit(); }" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Delete
                    </button>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('commitments.show', $commitment) }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        Update Commitment
                    </button>
                </div>
            </div>
        </form>

        <!-- Separate Delete Form (outside main form) -->
        <form id="delete-form" method="POST" action="{{ route('commitments.destroy', $commitment) }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
@endsection
