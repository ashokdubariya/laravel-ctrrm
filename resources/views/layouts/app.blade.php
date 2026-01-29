<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ auth()->user()->tenant->name ?? config('app.name') }}</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/ctrrm_favicon.png') }}">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Tailwind CSS CDN for testing/development -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
    <script>
        // Keyboard shortcuts
        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('keydown', function(e) {
                // Cmd/Ctrl + K for search (if implemented)
                if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                    e.preventDefault();
                    // Trigger search modal
                }
                
                // Cmd/Ctrl + / for keyboard shortcuts help
                if ((e.metaKey || e.ctrlKey) && e.key === '/') {
                    e.preventDefault();
                    alert('Keyboard Shortcuts:\n\nCtrl/Cmd + K: Search\nCtrl/Cmd + ,: Settings');
                }

                // Cmd/Ctrl + , for settings
                if ((e.metaKey || e.ctrlKey) && e.key === ',') {
                    e.preventDefault();
                    window.location.href = '/settings';
                }
            });
        });
    </script>
</head>
<body class="h-full">
    <div x-data="{ 
        sidebarOpen: false
    }" class="min-h-full">
        <!-- Mobile sidebar -->
        <div x-show="sidebarOpen" 
             x-cloak 
             class="relative z-50 lg:hidden" 
             role="dialog" 
             aria-modal="true">
            <div x-show="sidebarOpen"
                 x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-900/80"></div>

            <div class="fixed inset-0 flex">
                <div x-show="sidebarOpen"
                     x-transition:enter="transition ease-in-out duration-300 transform"
                     x-transition:enter-start="-translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transition ease-in-out duration-300 transform"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="-translate-x-full"
                     class="relative mr-16 flex w-full max-w-xs flex-1">
                    @include('partials.sidebar')
                </div>
            </div>
        </div>

        <!-- Desktop sidebar -->
        <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-72 lg:flex-col">
            @include('partials.sidebar')
        </div>

        <div class="lg:pl-72">
            <!-- Top nav -->
            <div class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 border-b border-gray-200 bg-white px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8">
                <button @click="sidebarOpen = true" type="button" class="-m-2.5 p-2.5 text-gray-700 lg:hidden">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
                    <div class="flex flex-1"></div>
                    <div class="flex items-center gap-x-4 lg:gap-x-6">
                        <!-- Profile dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" type="button" class="flex items-center gap-x-2">
                                <span class="sr-only">Open user menu</span>
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="h-9 w-9 rounded-full object-cover border-2 border-indigo-200">
                                @else
                                    <x-user-avatar :name="Auth::user()->name" size="md" />
                                @endif
                                <span class="hidden lg:flex lg:items-center">
                                    <span class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</span>
                                </span>
                            </button>

                            <div x-show="open"
                                 @click.away="open = false"
                                 x-cloak
                                 class="absolute right-0 z-10 mt-2.5 w-48 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5">
                                <a href="{{ route('profile.show') }}" class="block px-3 py-1 text-sm text-gray-900 hover:bg-gray-50">Your Profile</a>
                                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'manager')
                                <a href="{{ route('settings.index') }}" class="block px-3 py-1 text-sm text-gray-900 hover:bg-gray-50">Settings</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-3 py-1 text-sm text-gray-900 hover:bg-gray-50">Sign out</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <main class="py-10 bg-gray-50">
                <div class="px-4 sm:px-6 lg:px-8">
                    <!-- Trial Notice Banner -->
                    @if(auth()->user()->tenant->status === 'trial')
                    <div class="mb-6 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg shadow-lg p-4 text-white">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <span class="font-semibold">Free 14-Day Trial Active</span>
                                    <span class="text-indigo-100 ml-2">
                                        @php
                                            $daysLeft = now()->diffInDays(auth()->user()->tenant->trial_ends_at, false);
                                            $daysLeft = max(0, ceil($daysLeft));
                                        @endphp
                                        {{ $daysLeft }} day{{ $daysLeft !== 1 ? 's' : '' }} remaining
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @include('partials.flash-messages')

                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>
