@extends('layouts.app')

@section('title', 'Edit Client')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('clients.show', $client) }}" class="text-indigo-600 hover:text-indigo-800 inline-flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Client
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-2xl font-semibold text-gray-900 mb-6">Edit Client</h1>

        <form action="{{ route('clients.update', $client) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                        Full Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        value="{{ old('name', $client->name) }}">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Company -->
                <div>
                    <label for="company" class="block text-sm font-medium text-gray-700 mb-1">
                        Company
                    </label>
                    <input type="text" name="company" id="company"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        value="{{ old('company', $client->company_name) }}">
                    @error('company')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" id="email" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        value="{{ old('email', $client->email) }}">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                        Phone
                    </label>
                    <input type="tel" name="phone" id="phone"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        value="{{ old('phone', $client->primary_contact_phone) }}">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="active" {{ old('status', $client->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="paused" {{ old('status', $client->status) === 'paused' ? 'selected' : '' }}>Paused</option>
                        <option value="at_risk" {{ old('status', $client->status) === 'at_risk' ? 'selected' : '' }}>At Risk</option>
                        <option value="churned" {{ old('status', $client->status) === 'churned' ? 'selected' : '' }}>Churned</option>
                        <option value="won_back" {{ old('status', $client->status) === 'won_back' ? 'selected' : '' }}>Won Back</option>
                        <option value="inactive" {{ old('status', $client->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tier -->
                <div>
                    <label for="tier" class="block text-sm font-medium text-gray-700 mb-1">
                        Tier <span class="text-red-500">*</span>
                    </label>
                    <select name="tier" id="tier" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="bronze" {{ old('tier', $client->tier) === 'bronze' ? 'selected' : '' }}>Bronze</option>
                        <option value="silver" {{ old('tier', $client->tier) === 'silver' ? 'selected' : '' }}>Silver</option>
                        <option value="gold" {{ old('tier', $client->tier) === 'gold' ? 'selected' : '' }}>Gold</option>
                        <option value="platinum" {{ old('tier', $client->tier) === 'platinum' ? 'selected' : '' }}>Platinum</option>
                    </select>
                    @error('tier')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Owner -->
                <div>
                    <label for="owner_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Account Owner
                    </label>
                    <select name="owner_id" id="owner_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @foreach($owners as $owner)
                            <option value="{{ $owner->id }}" {{ old('owner_id', $client->owner_id) == $owner->id ? 'selected' : '' }}>
                                {{ $owner->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('owner_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Engagement Type -->
                <div>
                    <label for="engagement_type" class="block text-sm font-medium text-gray-700 mb-1">
                        Engagement Type
                    </label>
                    <select name="engagement_type" id="engagement_type"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="retainer" {{ old('engagement_type', $client->engagement_type) === 'retainer' ? 'selected' : '' }}>Retainer</option>
                        <option value="project" {{ old('engagement_type', $client->engagement_type) === 'project' ? 'selected' : '' }}>Project</option>
                        <option value="support" {{ old('engagement_type', $client->engagement_type) === 'support' ? 'selected' : '' }}>Support</option>
                        <option value="consulting" {{ old('engagement_type', $client->engagement_type) === 'consulting' ? 'selected' : '' }}>Consulting</option>
                        <option value="custom" {{ old('engagement_type', $client->engagement_type) === 'custom' ? 'selected' : '' }}>Custom</option>
                    </select>
                    @error('engagement_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Industry -->
                <div>
                    <label for="industry" class="block text-sm font-medium text-gray-700 mb-1">
                        Industry
                    </label>
                    <input type="text" name="industry" id="industry"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        value="{{ old('industry', $client->industry) }}">
                    @error('industry')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Relationship Start Date -->
                <div>
                    <label for="relationship_start_date" class="block text-sm font-medium text-gray-700 mb-1">
                        Relationship Start Date
                    </label>
                    <input type="date" name="relationship_start_date" id="relationship_start_date"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        value="{{ old('relationship_start_date', $client->relationship_start_date?->format('Y-m-d')) }}">
                    @error('relationship_start_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contract Value -->
                <div>
                    <label for="contract_value" class="block text-sm font-medium text-gray-700 mb-1">
                        Contract Value
                    </label>
                    <input type="number" name="contract_value" id="contract_value" step="0.01" min="0"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        value="{{ old('contract_value', $client->contract_value) }}">
                    @error('contract_value')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Notes -->
            <div class="mt-6">
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                    Notes
                </label>
                <textarea name="notes" id="notes" rows="4"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('notes', $client->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="mt-8 flex items-center justify-end space-x-3">
                <a href="{{ route('clients.show', $client) }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Update Client
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
