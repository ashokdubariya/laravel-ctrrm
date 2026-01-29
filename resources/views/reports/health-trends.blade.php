@extends('layouts.app')

@section('title', 'Health Trends Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Health Trends Report</h1>
        <a href="{{ route('reports.index') }}" class="text-gray-600 hover:text-gray-900">Back to Reports</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-lg font-semibold">Client Health Score Trends</h2>
                <p class="text-sm text-gray-600 mt-1">Track overall client health and distribution</p>
            </div>
            <form method="GET" class="flex space-x-2">
                <select name="days" class="px-3 py-2 border rounded-lg" onchange="this.form.submit()">
                    <option value="7" {{ $days == 7 ? 'selected' : '' }}>Last 7 days</option>
                    <option value="14" {{ $days == 14 ? 'selected' : '' }}>Last 14 days</option>
                    <option value="30" {{ $days == 30 ? 'selected' : '' }}>Last 30 days</option>
                    <option value="60" {{ $days == 60 ? 'selected' : '' }}>Last 60 days</option>
                    <option value="90" {{ $days == 90 ? 'selected' : '' }}>Last 90 days</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-4 gap-4 mb-8">
            @php
                $categories = [
                    'excellent' => ['label' => 'Excellent', 'bg' => 'bg-green-50', 'text' => 'text-green-600', 'count_text' => 'text-green-900', 'count' => 0, 'range' => '80-100'],
                    'good' => ['label' => 'Good', 'bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'count_text' => 'text-blue-900', 'count' => 0, 'range' => '60-79'],
                    'fair' => ['label' => 'Fair', 'bg' => 'bg-yellow-50', 'text' => 'text-yellow-600', 'count_text' => 'text-yellow-900', 'count' => 0, 'range' => '40-59'],
                    'poor' => ['label' => 'Poor', 'bg' => 'bg-red-50', 'text' => 'text-red-600', 'count_text' => 'text-red-900', 'count' => 0, 'range' => '0-39'],
                ];
                
                foreach($clientDistribution as $dist) {
                    if (isset($categories[$dist->category])) {
                        $categories[$dist->category]['count'] = $dist->count;
                    }
                }
            @endphp

            @foreach($categories as $key => $category)
                <div class="rounded-lg p-4 {{ $category['bg'] }}">
                    <p class="text-sm font-medium {{ $category['text'] }}">{{ $category['label'] }}</p>
                    <p class="text-2xl font-semibold mt-2 {{ $category['count_text'] }}">{{ $category['count'] }}</p>
                    <p class="text-xs mt-1 {{ $category['text'] }}">{{ $category['range'] }} score</p>
                </div>
            @endforeach
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-4">Average Health Score Trend</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                @if($trends->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b">
                                    <th class="text-left py-2 px-4 text-sm font-medium text-gray-600">Date</th>
                                    <th class="text-right py-2 px-4 text-sm font-medium text-gray-600">Avg Score</th>
                                    <th class="text-right py-2 px-4 text-sm font-medium text-gray-600">Clients Calculated</th>
                                    <th class="text-right py-2 px-4 text-sm font-medium text-gray-600">Trend</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $prevScore = null; @endphp
                                @foreach($trends as $index => $trend)
                                    @php
                                        $scoreChange = $prevScore !== null ? $trend->avg_score - $prevScore : 0;
                                        $prevScore = $trend->avg_score;
                                    @endphp
                                    <tr class="border-b last:border-0 hover:bg-gray-100">
                                        <td class="py-2 px-4 text-sm">{{ \Carbon\Carbon::parse($trend->date)->format('M d, Y') }}</td>
                                        <td class="text-right py-2 px-4">
                                            <span class="text-sm font-medium">{{ round($trend->avg_score, 1) }}</span>
                                        </td>
                                        <td class="text-right py-2 px-4 text-sm">{{ $trend->clients_calculated }}</td>
                                        <td class="text-right py-2 px-4">
                                            @if($index > 0)
                                                @if($scoreChange > 0)
                                                    <span class="text-green-600 text-sm">
                                                        <i class="fas fa-arrow-up"></i> +{{ round($scoreChange, 1) }}
                                                    </span>
                                                @elseif($scoreChange < 0)
                                                    <span class="text-red-600 text-sm">
                                                        <i class="fas fa-arrow-down"></i> {{ round($scoreChange, 1) }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-400 text-sm">
                                                        <i class="fas fa-minus"></i> 0
                                                    </span>
                                                @endif
                                            @else
                                                <span class="text-gray-400 text-sm">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-chart-line text-gray-300 text-4xl mb-3"></i>
                        <p class="text-gray-400">No trend data available for the selected period</p>
                        <p class="text-sm text-gray-400 mt-2">Health scores need to be calculated first</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
