<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'System Requirements') - {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/ctrrm_favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl w-full">
            <!-- Header -->
            <div class="text-center mb-8">
                <img src="{{ asset('assets/images/ctrrm-logo.png') }}" alt="Logo" class="mx-auto h-20 w-auto mb-6">
                <h1 class="text-3xl font-semibold text-gray-900 mb-2">
                    System Requirements
                </h1>
                <p class="text-gray-600">Step 1 of 5</p>
            </div>

            <div class="bg-white py-8 px-6 shadow-xl rounded-2xl border border-gray-100">
                <div class="mb-8">
                    <div class="flex items-start space-x-3 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                        <svg class="w-6 h-6 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-blue-800">
                            <strong class="font-semibold">Checking your system...</strong> Make sure all requirements are met before proceeding.
                        </p>
                    </div>
                </div>

                <!-- PHP Extensions -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">PHP Extensions</h2>
                    <div class="space-y-2">
                        @foreach($requirements as $requirement)
                            <div class="flex items-center justify-between p-3 rounded-lg {{ $requirement['check'] ? 'bg-green-50' : 'bg-red-50' }}">
                                <span class="{{ $requirement['check'] ? 'text-green-900' : 'text-red-900' }}">
                                    {{ $requirement['name'] }}
                                </span>
                                <span>
                                    @if($requirement['check'])
                                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @else
                                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Directory Permissions -->
                <div class="mb-8">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Directory Permissions</h2>
                    <div class="space-y-2">
                        @foreach($permissions as $path => $writable)
                            <div class="flex items-center justify-between p-3 rounded-lg {{ $writable ? 'bg-green-50' : 'bg-red-50' }}">
                                <span class="{{ $writable ? 'text-green-900' : 'text-red-900' }}">
                                    {{ $path }}
                                </span>
                                <span>
                                    @if($writable)
                                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @else
                                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                @php
                    $canProceed = !in_array(false, array_column($requirements, 'check')) && !in_array(false, $permissions);
                @endphp

                <div class="flex justify-between pt-4">
                    <a href="{{ route('installer.welcome') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back
                    </a>
                    @if($canProceed)
                        <a href="{{ route('installer.database') }}" 
                           class="inline-flex items-center px-6 py-3 border border-transparent text-base font-semibold rounded-lg text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-lg transform transition hover:scale-[1.02]">
                            Continue
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    @else
                        <button disabled 
                                class="inline-flex items-center px-6 py-3 bg-gray-300 text-gray-500 font-semibold rounded-lg cursor-not-allowed">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            Fix Requirements First
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>
