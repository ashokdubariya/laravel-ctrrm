@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-semibold text-gray-900">Reports</h1>
        <p class="text-gray-600 mt-1">Analytics and insights</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Health Trends -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Health Trends</h3>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-chart-line text-blue-600"></i>
                </div>
            </div>
            <p class="text-gray-600 mb-4">Track client health score trends over time</p>
            <a href="{{ route('reports.health-trends') }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                View Report
            </a>
        </div>

        <!-- Commitment Performance -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Commitment Performance</h3>
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-tasks text-green-600"></i>
                </div>
            </div>
            <p class="text-gray-600 mb-4">Analyze commitment completion rates</p>
            <a href="{{ route('reports.commitment-performance') }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                View Report
            </a>
        </div>

        <!-- Interaction Report -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Interaction Analysis</h3>
                <div class="bg-purple-100 p-3 rounded-lg">
                    <i class="fas fa-comments text-purple-600"></i>
                </div>
            </div>
            <p class="text-gray-600 mb-4">Review interaction patterns and sentiment</p>
            <a href="{{ route('reports.interaction-analysis') }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                View Report
            </a>
        </div>

        <!-- Client Risk Report -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Client Risk</h3>
                <div class="bg-red-100 p-3 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
            </div>
            <p class="text-gray-600 mb-4">Identify at-risk and churned clients</p>
            <a href="{{ route('reports.client-risk') }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                View Report
            </a>
        </div>
    </div>
</div>
@endsection
