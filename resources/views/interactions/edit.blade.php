@extends('layouts.app')

@section('title', 'Edit Interaction')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Edit Interaction</h1>
            <p class="text-gray-600 mt-1">Update interaction details</p>
        </div>
        <a href="{{ route('interactions.show', $interaction) }}" class="text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Interaction
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('interactions.update', $interaction) }}">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <!-- Client -->
                <div>
                    <label for="client_id" class="block text-sm font-medium text-gray-700">Client *</label>
                    <select name="client_id" id="client_id" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('client_id') border-red-500 @enderror">
                        <option value="">Select a client...</option>
                        @foreach(\App\Models\Client::orderBy('name')->get() as $client)
                            <option value="{{ $client->id }}" {{ old('client_id', $interaction->client_id) == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Interaction Type -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700">Interaction Type *</label>
                    <select name="type" id="type" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('type') border-red-500 @enderror">
                        <option value="">Select type...</option>
                        <option value="email" {{ old('type', $interaction->type) == 'email' ? 'selected' : '' }}>Email</option>
                        <option value="phone" {{ old('type', $interaction->type) == 'phone' ? 'selected' : '' }}>Phone Call</option>
                        <option value="meeting" {{ old('type', $interaction->type) == 'meeting' ? 'selected' : '' }}>Meeting</option>
                        <option value="video_call" {{ old('type', $interaction->type) == 'video_call' ? 'selected' : '' }}>Video Call</option>
                        <option value="chat" {{ old('type', $interaction->type) == 'chat' ? 'selected' : '' }}>Chat</option>
                        <option value="support_ticket" {{ old('type', $interaction->type) == 'support_ticket' ? 'selected' : '' }}>Support Ticket</option>
                        <option value="social_media" {{ old('type', $interaction->type) == 'social_media' ? 'selected' : '' }}>Social Media</option>
                        <option value="other" {{ old('type', $interaction->type) == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Interaction Date -->
                <div>
                    <label for="interaction_date" class="block text-sm font-medium text-gray-700">Interaction Date *</label>
                    <input type="date" name="interaction_date" id="interaction_date" value="{{ old('interaction_date', $interaction->interaction_date->format('Y-m-d')) }}" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('interaction_date') border-red-500 @enderror">
                    @error('interaction_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Summary -->
                <div>
                    <label for="summary" class="block text-sm font-medium text-gray-700">Summary *</label>
                    <input type="text" name="summary" id="summary" value="{{ old('summary', $interaction->summary) }}" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('summary') border-red-500 @enderror">
                    @error('summary')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                    <textarea name="notes" id="notes" rows="4" 
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('notes') border-red-500 @enderror">{{ old('notes', $interaction->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sentiment -->
                <div>
                    <label for="sentiment" class="block text-sm font-medium text-gray-700">Sentiment</label>
                    <select name="sentiment" id="sentiment" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="positive" {{ old('sentiment', $interaction->sentiment) == 'positive' ? 'selected' : '' }}>Positive</option>
                        <option value="neutral" {{ old('sentiment', $interaction->sentiment) == 'neutral' ? 'selected' : '' }}>Neutral</option>
                        <option value="negative" {{ old('sentiment', $interaction->sentiment) == 'negative' ? 'selected' : '' }}>Negative</option>
                        <option value="mixed" {{ old('sentiment', $interaction->sentiment) == 'mixed' ? 'selected' : '' }}>Mixed</option>
                    </select>
                </div>

                <!-- Duration -->
                <div>
                    <label for="duration_minutes" class="block text-sm font-medium text-gray-700">Duration (minutes)</label>
                    <input type="number" name="duration_minutes" id="duration_minutes" value="{{ old('duration_minutes', $interaction->duration_minutes) }}" min="0"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>

                <!-- Response Time -->
                <div>
                    <label for="response_time_hours" class="block text-sm font-medium text-gray-700">Response Time (hours)</label>
                    <input type="number" name="response_time_hours" id="response_time_hours" value="{{ old('response_time_hours', $interaction->response_time_hours) }}" min="0" step="0.1"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('interactions.show', $interaction) }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-save mr-2"></i>
                    Update Interaction
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
