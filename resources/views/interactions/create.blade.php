@extends('layouts.app')

@section('title', 'Log Interaction')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">Log Interaction</h1>
            <p class="text-gray-600 mt-1">Record a client touchpoint</p>
        </div>
        <a href="{{ route('interactions.index') }}" class="text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to List
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('interactions.store') }}">
            @csrf

            <div class="space-y-4">
                <!-- Client -->
                <div>
                    <label for="client_id" class="block text-sm font-medium text-gray-700">Client *</label>
                    <select name="client_id" id="client_id" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('client_id') border-red-500 @enderror">
                        <option value="">Select a client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id', $preselectedClientId) == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Type and Date -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700">Type *</label>
                        <select name="type" id="type" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('type') border-red-500 @enderror">
                            <option value="">Select type</option>
                            <option value="meeting" {{ old('type') == 'meeting' ? 'selected' : '' }}>Meeting</option>
                            <option value="email" {{ old('type') == 'email' ? 'selected' : '' }}>Email</option>
                            <option value="call" {{ old('type') == 'call' ? 'selected' : '' }}>Call</option>
                            <option value="chat" {{ old('type') == 'chat' ? 'selected' : '' }}>Chat</option>
                            <option value="support_ticket" {{ old('type') == 'support_ticket' ? 'selected' : '' }}>Support Ticket</option>
                            <option value="demo" {{ old('type') == 'demo' ? 'selected' : '' }}>Demo</option>
                            <option value="training" {{ old('type') == 'training' ? 'selected' : '' }}>Training</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="interaction_date" class="block text-sm font-medium text-gray-700">Date *</label>
                        <input type="date" name="interaction_date" id="interaction_date" value="{{ old('interaction_date', now()->format('Y-m-d')) }}" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('interaction_date') border-red-500 @enderror">
                        @error('interaction_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Summary -->
                <div>
                    <label for="summary" class="block text-sm font-medium text-gray-700">Summary *</label>
                    <input type="text" name="summary" id="summary" value="{{ old('summary') }}" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('summary') border-red-500 @enderror">
                    @error('summary')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                    <textarea name="notes" id="notes" rows="4"
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('notes') border-red-500 @enderror">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sentiment -->
                <div>
                    <label for="sentiment" class="block text-sm font-medium text-gray-700">Sentiment *</label>
                    <select name="sentiment" id="sentiment" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('sentiment') border-red-500 @enderror">
                        <option value="positive" {{ old('sentiment', 'neutral') == 'positive' ? 'selected' : '' }}>Positive</option>
                        <option value="neutral" {{ old('sentiment', 'neutral') == 'neutral' ? 'selected' : '' }}>Neutral</option>
                        <option value="negative" {{ old('sentiment') == 'negative' ? 'selected' : '' }}>Negative</option>
                    </select>
                    @error('sentiment')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Related Commitment -->
                <div>
                    <label for="commitment_id" class="block text-sm font-medium text-gray-700">Related Commitment (Optional)</label>
                    <select name="commitment_id" id="commitment_id"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">None</option>
                        @foreach($commitments as $commitment)
                            <option value="{{ $commitment->id }}" {{ old('commitment_id') == $commitment->id ? 'selected' : '' }}>
                                {{ $commitment->title }} ({{ $commitment->client->name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Follow-up Required -->
                <div class="flex items-center">
                    <input type="checkbox" name="follow_up_required" id="follow_up_required" value="1" {{ old('follow_up_required') ? 'checked' : '' }}
                           class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                    <label for="follow_up_required" class="ml-2 block text-sm text-gray-900">
                        Follow-up required
                    </label>
                </div>

                <!-- Follow-up Date (shown if checkbox is checked) -->
                <div id="follow_up_date_container" class="hidden">
                    <label for="follow_up_date" class="block text-sm font-medium text-gray-700">Follow-up Date</label>
                    <input type="date" name="follow_up_date" id="follow_up_date" value="{{ old('follow_up_date') }}"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('interactions.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    Log Interaction
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('follow_up_required').addEventListener('change', function() {
    document.getElementById('follow_up_date_container').classList.toggle('hidden', !this.checked);
});

// Show on page load if checked
if (document.getElementById('follow_up_required').checked) {
    document.getElementById('follow_up_date_container').classList.remove('hidden');
}
</script>
@endsection
