<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Chit Funds Portal') - Radhe Crackers</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    @livewireStyles
    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Dedicated Top Navigation Bar (Separate Chit Funds Workspace) -->
    <header class="bg-white shadow-sm border-b sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-3 py-3">
                <!-- Brand & Portal Title -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('chitfunds.index') }}" class="flex items-center gap-2.5">
                        <img src="{{ asset('images/logo/2.png') }}"
                             alt="Radhe Crackers"
                             class="h-9 sm:h-10 w-auto object-contain">
                    </a>
                    <div class="h-6 w-px bg-gray-200 hidden sm:block"></div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm sm:text-base font-extrabold text-[#1E093B]">Chit Funds Portal</span>
                            <span class="text-[10px] bg-amber-100 text-amber-900 font-black px-2 py-0.5 rounded-full uppercase">Admin</span>
                        </div>
                    </div>
                </div>

                <!-- Portal Quick Actions & Admin User Menu -->
                <div class="flex items-center gap-2 sm:gap-3 text-xs">
                    <a href="{{ route('chit-funds.index') }}" target="_blank" class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-900 font-bold transition">
                        <i class="fas fa-external-link-alt"></i>
                        <span>Customer Page</span>
                    </a>

                    <div x-data="{ userMenuOpen: false }" class="relative">
                        <button @click="userMenuOpen = !userMenuOpen" type="button" class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-[#1E093B] text-white font-bold shadow-sm hover:opacity-95 transition">
                            <div class="w-6 h-6 bg-amber-400 text-gray-950 rounded-full flex items-center justify-center text-[11px] font-black">
                                <i class="fas fa-user"></i>
                            </div>
                            <span class="hidden sm:inline max-w-[120px] truncate">{{ Auth::user()?->name ?? 'Admin' }}</span>
                            <i class="fas fa-chevron-down text-[10px]"></i>
                        </button>

                        <div x-show="userMenuOpen"
                             @click.away="userMenuOpen = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50 text-xs"
                             style="display: none;">
                            <a href="{{ route('home') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 font-semibold">
                                <i class="fas fa-home mr-2"></i> View Website
                            </a>
                            <form method="POST" action="{{ route('chitfunds.logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-rose-700 hover:bg-rose-50 font-bold">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl text-xs font-semibold">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>
        @endif

        @if(session('warning'))
            <div class="mb-4 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-xl text-xs font-semibold">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                {{ session('warning') }}
            </div>
        @endif

        @if(session('info'))
            <div class="mb-4 bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded-xl text-xs font-semibold">
                <i class="fas fa-info-circle mr-2"></i>
                {{ session('info') }}
            </div>
        @endif

        @yield('content')
    </main>

    @livewireScripts
    @stack('scripts')
</body>
</html>

