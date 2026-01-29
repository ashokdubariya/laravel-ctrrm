@extends('layouts.app')

@section('title', 'Health Score History')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Health Score History</h1>
        <a href="{{ route('health-scores.index') }}" class="text-gray-600 hover:text-gray-900">Back to Dashboard</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="GET" class="grid grid-cols-4 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium">Client</label>
                <select name="client_id" class="mt-1 block w-full px-3 py-2 border rounded-lg">
                    <option value="">All Clients</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium">From Date</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="mt-1 block w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium">To Date</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="mt-1 block w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="flex items-end">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg w-full">Filter</button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Change</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reason</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($history as $record)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $record->created_at->format('M d, Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <a href="{{ route('clients.show', $record->client) }}" class="text-indigo-600 hover:underline">
                                    {{ $record->client->name }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex items-center">
                                    <span class="font-medium">{{ $record->new_score }}</span>
                                    <div class="ml-2 w-24 bg-gray-200 rounded-full h-2">
                                        @php
                                            $scoreColor = $record->new_score >= 80 ? 'bg-green-500' : 
                                                        ($record->new_score >= 60 ? 'bg-blue-500' : 
                                                        ($record->new_score >= 40 ? 'bg-yellow-500' : 'bg-red-500'));
                                        @endphp
                                        <div class="{{ $scoreColor }} h-2 rounded-full" style="width: {{ $record->new_score }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($record->old_score !== null)
                                    @php
                                        $change = $record->new_score - $record->old_score;
                                        $changeColor = $change > 0 ? 'text-green-600' : ($change < 0 ? 'text-red-600' : 'text-gray-600');
                                        $changeIcon = $change > 0 ? '^' : ($change < 0 ? '<' : '>');
                                    @endphp
                                    <span class="{{ $changeColor }}">
                                        {{ $changeIcon }} {{ abs($change) }}
                                    </span>
                                @else
                                    <span class="text-gray-400">Initial</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $record->change_reason ?? 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">No history records found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $history->links() }}
        </div>
    </div>
</div>
@endsection
