<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Installation Complete') - {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/ctrrm_favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl w-full">
            <div class="bg-white py-8 px-6 shadow-xl rounded-2xl border border-gray-100 text-center">
                <div class="mb-6">
                    <svg class="w-20 h-20 text-green-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>

                <h1 class="text-3xl font-semibold text-gray-900 mb-4">
                    Installation Complete!
                </h1>

                <p class="text-gray-600 mb-8">
                    Client Trust &amp; Relationship Risk Monitor has been successfully installed. You can now log in with your admin credentials.
                </p>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8 text-left">
                    <h2 class="font-semibold text-blue-900 mb-3">Next Steps:</h2>
                    <ul class="space-y-2 text-blue-800 text-sm">
                        <li>Log in and configure your settings</li>
                        <li>Add your first client</li>
                        <li>Set up scheduled tasks (cron jobs)</li>
                    </ul>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-8 text-left">
                    <h3 class="font-semibold text-yellow-900 mb-2">Configure Cron Job</h3>
                    <p class="text-sm text-yellow-800 mb-2">Add this line to your crontab for scheduled tasks:</p>
                    <code class="block bg-gray-800 text-white p-3 rounded text-sm">
                        * * * * * cd {{ base_path() }} && php artisan schedule:run >> /dev/null 2>&1
                    </code>
                </div>

                <a href="{{ route('login') }}" 
                   class="inline-flex items-center px-8 py-3 border border-transparent text-base font-semibold rounded-lg text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-lg transform transition hover:scale-[1.02]">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Go to Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>
