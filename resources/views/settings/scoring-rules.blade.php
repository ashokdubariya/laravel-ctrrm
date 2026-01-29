@extends('layouts.app')

@section('title', 'Scoring Rules')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Health Score Calculation Rules</h1>
        <a href="{{ route('settings.index') }}" class="text-gray-600 hover:text-gray-900">Back to Settings</a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-gray-600 mb-6">Configure the weights and rules for calculating client health scores. The total weight should equal 100%.</p>

        <form method="POST" action="{{ route('settings.update-scoring-rules') }}">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                @php
                    $totalWeight = 0;
                @endphp

                @forelse($rules as $index => $rule)
                    @php
                        $totalWeight += $rule->weight;
                    @endphp
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="grid grid-cols-12 gap-4 items-center">
                            <div class="col-span-5">
                                <input type="hidden" name="rules[{{ $index }}][id]" value="{{ $rule->id }}">
                                <label class="block text-sm font-medium text-gray-700">{{ $rule->name }}</label>
                                <p class="text-xs text-gray-500 mt-1">{{ $rule->description }}</p>
                            </div>
                            
                            <div class="col-span-3">
                                <label class="block text-xs text-gray-600 mb-1">Rule Type</label>
                                <span class="text-sm font-medium">{{ ucfirst(str_replace('_', ' ', $rule->rule_type)) }}</span>
                            </div>

                            <div class="col-span-2">
                                <label class="block text-xs text-gray-600 mb-1">Weight (%)</label>
                                <input type="number" name="rules[{{ $index }}][weight]" value="{{ $rule->weight }}" 
                                    min="0" max="100" class="block w-full px-3 py-2 border rounded-lg" required>
                            </div>

                            <div class="col-span-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="rules[{{ $index }}][is_active]" value="1" 
                                        {{ $rule->is_active ? 'checked' : '' }} 
                                        class="h-4 w-4 text-indigo-600 rounded">
                                    <span class="ml-2 text-sm">Active</span>
                                </label>
                            </div>
                        </div>

                        @if($rule->rule_type === 'threshold')
                            <div class="mt-3 grid grid-cols-3 gap-4 bg-gray-50 p-3 rounded">
                                <div>
                                    <label class="text-xs text-gray-600">Threshold Value</label>
                                    <p class="text-sm font-medium">{{ $rule->threshold_value ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="text-xs text-gray-600">Threshold Operator</label>
                                    <p class="text-sm font-medium">{{ $rule->threshold_operator ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="text-xs text-gray-600">Score Impact</label>
                                    <p class="text-sm font-medium">{{ $rule->score_impact }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        No scoring rules configured yet.
                    </div>
                @endforelse
            </div>

            @if($rules->count() > 0)
                <div class="mt-6 pt-6 border-t">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Total Weight</p>
                            <p class="text-2xl font-semibold {{ $totalWeight == 100 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $totalWeight }}%
                            </p>
                            @if($totalWeight != 100)
                                <p class="text-xs text-red-600 mt-1">⚠ Total weight should equal 100%</p>
                            @endif
                        </div>
                        
                        <div class="flex space-x-3">
                            <a href="{{ route('settings.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg">
                                Cancel
                            </a>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                                Update Rules
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </form>
    </div>

    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h3 class="font-medium text-blue-900 mb-2">How Health Scores Are Calculated</h3>
        <ul class="text-sm text-blue-800 space-y-1">
            <li>Each rule contributes to the total health score based on its weight</li>
            <li>The final score is calculated as: (Sum of all weighted rule scores) / Total weight</li>
            <li>Scores range from 0-100, with higher scores indicating healthier client relationships</li>
            <li>Only active rules are included in the calculation</li>
        </ul>
    </div>
</div>
@endsection
