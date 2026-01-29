@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-semibold text-gray-900 dark:text-gray-100">Settings</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Manage your application settings</p>
    </div>

    <!-- Settings Tabs -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow" x-data="{ tab: 'general' }">
        <div class="border-b border-gray-200 dark:border-gray-700">
            <nav class="flex -mb-px">
                <button @click="tab = 'general'" 
                    :class="tab === 'general' ? 'border-indigo-600 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300'"
                    class="px-6 py-3 text-sm font-medium border-b-2">
                    General
                </button>
                <button @click="tab = 'scoring'" 
                    :class="tab === 'scoring' ? 'border-indigo-600 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300'"
                    class="px-6 py-3 text-sm font-medium border-b-2">
                    Scoring Rules
                </button>
                <button @click="tab = 'notifications'" 
                    :class="tab === 'notifications' ? 'border-indigo-600 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300'"
                    class="px-6 py-3 text-sm font-medium border-b-2">
                    Notifications
                </button>
            </nav>
        </div>

        <div class="p-6">
            <!-- General Settings -->
            <div x-show="tab === 'general'" x-cloak>
                <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-4">General Settings</h2>
                <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4 max-w-2xl">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Company Logo</label>
                            <div class="flex items-center space-x-4">
                                @if($tenant->logo)
                                    <img src="{{ asset('storage/' . $tenant->logo) }}" alt="Logo" class="h-14 w-auto border rounded p-1">
                                @else
                                    <div class="h-16 w-16 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center">
                                        <i class="fas fa-image text-gray-400"></i>
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <input type="file" name="logo" accept="image/*" 
                                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                    <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF up to 2MB</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Company Name</label>
                            <input type="text" name="company_name" value="{{ $settings->company_name ?? '' }}"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Time Zone</label>
                            <select name="timezone" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                <option value="America/New_York" {{ ($settings->timezone ?? 'UTC') === 'America/New_York' ? 'selected' : '' }}>Eastern Time</option>
                                <option value="America/Chicago" {{ ($settings->timezone ?? 'UTC') === 'America/Chicago' ? 'selected' : '' }}>Central Time</option>
                                <option value="America/Denver" {{ ($settings->timezone ?? 'UTC') === 'America/Denver' ? 'selected' : '' }}>Mountain Time</option>
                                <option value="America/Los_Angeles" {{ ($settings->timezone ?? 'UTC') === 'America/Los_Angeles' ? 'selected' : '' }}>Pacific Time</option>
                                <option value="UTC" {{ ($settings->timezone ?? 'UTC') === 'UTC' ? 'selected' : '' }}>UTC</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date Format</label>
                            <select name="date_format" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                <option value="Y-m-d" {{ ($settings->date_format ?? 'Y-m-d') === 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD</option>
                                <option value="m/d/Y" {{ ($settings->date_format ?? 'Y-m-d') === 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY</option>
                                <option value="d/m/Y" {{ ($settings->date_format ?? 'Y-m-d') === 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY</option>
                            </select>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Scoring Rules -->
            <div x-show="tab === 'scoring'" x-cloak>
                <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-4">Health Score Calculation</h2>
                <form action="{{ route('settings.update-scoring-rules') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6 max-w-3xl">
                        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                            <p class="text-sm text-blue-900 dark:text-blue-200">
                                <i class="fas fa-info-circle mr-2"></i>
                                Adjust the weight of each factor in the health score calculation. Total must equal 100%.
                            </p>
                        </div>

                        @foreach($scoringRules ?? [] as $rule)
                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="font-semibold text-gray-900 dark:text-gray-100">{{ ucwords(str_replace('_', ' ', $rule->factor_key ?? $rule->rule_name)) }}</h3>
                                <span class="text-2xl font-semibold text-indigo-600 dark:text-indigo-400">{{ $rule->weight }}%</span>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ $rule->rule_name ?? 'Weight for ' . ucwords(str_replace('_', ' ', $rule->factor_key)) }}</p>
                            <input type="range" name="weights[{{ $rule->factor_key }}]" 
                                min="0" max="100" value="{{ $rule->weight }}"
                                class="w-full"
                                oninput="this.parentElement.querySelector('span.text-2xl').textContent = this.value + '%'">
                        </div>
                        @endforeach

                        <div class="pt-4">
                            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                Save Scoring Rules
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Notifications -->
            <div x-show="tab === 'notifications'" x-cloak>
                <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-4">Notification Preferences</h2>
                <form action="{{ route('settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form_type" value="notifications">

                    <div class="space-y-4 max-w-2xl">
                        <div class="flex items-center justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                            <div>
                                <h4 class="font-medium text-gray-900 dark:text-gray-100">Email Notifications</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Receive email alerts for critical events</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="email_notifications" value="0">
                                <input type="checkbox" name="email_notifications" value="1" {{ ($settings->email_notifications ?? true) ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                            </label>
                        </div>

                        <div class="flex items-center justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                            <div>
                                <h4 class="font-medium text-gray-900 dark:text-gray-100">Daily Digest</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Receive a daily summary email</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="daily_digest" value="0">
                                <input type="checkbox" name="daily_digest" value="1" {{ ($settings->daily_digest ?? true) ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                            </label>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                Save Preferences
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
