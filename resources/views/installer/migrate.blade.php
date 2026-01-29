<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Database Migration') - {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/ctrrm_favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl w-full">
            <!-- Header -->
            <div class="text-center mb-8">
                <img src="{{ asset('assets/images/ctrrm-logo.png') }}" alt="Logo" class="mx-auto h-20 w-auto mb-6">
                <h1 class="text-3xl font-semibold text-gray-900 mb-2">
                    Database Migration
                </h1>
                <p class="text-gray-600">Step 3 of 5</p>
            </div>

            <div class="bg-white py-8 px-6 shadow-xl rounded-2xl border border-gray-100">

                @if (session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                        <p class="text-red-800">{{ session('error') }}</p>
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                        <p class="text-green-800">{{ session('success') }}</p>
                    </div>
                @endif

                <div class="mb-8">
                    <div class="border-l-4 border-blue-500 bg-blue-50 p-4">
                        <p class="text-blue-800">
                            <strong>Database Connection Successful!</strong><br>
                            Click the button below to create the database tables.
                        </p>
                    </div>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-8">
                    <h3 class="font-semibold text-yellow-900 mb-2">What will happen:</h3>
                    <ul class="text-sm text-yellow-800 space-y-1">
                        <li>Create all necessary database tables</li>
                        <li>Set up relationships and indexes</li>
                        <li>Prepare the application for first use</li>
                    </ul>
                </div>

                <form action="{{ route('installer.migrate.execute') }}" method="POST">
                    @csrf
                    
                    <div id="migration-status" class="hidden mb-6">
                        <div class="bg-gray-100 rounded-lg p-4">
                            <div class="flex items-center">
                                <svg class="animate-spin h-5 w-5 text-indigo-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="text-gray-700">Running migrations... Please wait.</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between pt-4">
                        <a href="{{ route('installer.database') }}" 
                           class="inline-flex items-center px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Back
                        </a>
                        <button type="submit" 
                                id="migrate-btn"
                                onclick="document.getElementById('migration-status').classList.remove('hidden');"
                                class="inline-flex items-center px-6 py-3 border border-transparent text-base font-semibold rounded-lg text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-lg transform transition hover:scale-[1.02]">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Run Migrations
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
