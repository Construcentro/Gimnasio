<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GymApp') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="font-sans antialiased bg-dark text-gray-200" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden relative">
        <!-- Sidebar Overlay (mobile) -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/50 lg:hidden transition-opacity"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        </div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-72 bg-surface border-r border-gray-800 transition-transform duration-300 transform lg:translate-x-0 lg:static lg:inset-0 flex-shrink-0">
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="flex items-center justify-between h-16 px-6 border-b border-gray-800">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white uppercase tracking-wider">GymApp</span>
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('dashboard') ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-500 group-hover:text-primary transition-colors' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    @auth
                        @php
                            $role = auth()->user()->role;
                            $isAdmin = auth()->user()->is_admin || $role === 'admin' || $role === 'instructor';
                        @endphp

                        @if ($isAdmin)
                            <div class="px-4 pt-4 pb-2 text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                                Administración</div>

                            <a href="{{ route('admin.users.index') }}"
                                class="flex items-center px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('admin.users.*') ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-gray-500 group-hover:text-primary transition-colors' }}"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                                <span class="font-medium">Usuarios</span>
                            </a>

                            <a href="{{ route('admin.payments.index') }}"
                                class="flex items-center px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('admin.payments.*') ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.payments.*') ? 'text-white' : 'text-gray-500 group-hover:text-primary transition-colors' }}"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                    </path>
                                </svg>
                                <span class="font-medium">Pagos</span>
                            </a>

                            <a href="{{ route('admin.routines.index') }}"
                                class="flex items-center px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('admin.routines.*') ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.routines.*') ? 'text-white' : 'text-gray-500 group-hover:text-primary transition-colors' }}"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                                <span class="font-medium">Rutinas</span>
                            </a>

                            <a href="{{ route('admin.reports') }}"
                                class="flex items-center px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('admin.reports') ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.reports') ? 'text-white' : 'text-gray-500 group-hover:text-primary transition-colors' }}"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                                <span class="font-medium">Reportes</span>
                            </a>
                        @endif
                    @endauth

                    <div class="px-4 pt-4 pb-2 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Explorar
                    </div>

                    <a href="{{ route('routines.public') }}"
                        class="flex items-center px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('routines.public') ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('routines.public') ? 'text-white' : 'text-gray-500 group-hover:text-primary transition-colors' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                            </path>
                        </svg>
                        <span class="font-medium">Ver Rutinas Públicas</span>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('profile.*') ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('profile.*') ? 'text-white' : 'text-gray-500 group-hover:text-primary transition-colors' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                            </path>
                        </svg>
                        <span class="font-medium">Mi Perfil</span>
                    </a>
                </nav>

                <!-- User Section -->
                @auth
                    <div class="border-t border-gray-800 p-6 bg-dark/30">
                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center justify-between hover:bg-surface rounded-2xl p-3 transition-all group border border-transparent hover:border-gray-800">
                            <div class="flex items-center space-x-3">
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-primary to-orange-600 rounded-full flex items-center justify-center ring-2 ring-gray-800 group-hover:ring-primary transition-all">
                                    @php
                                        $initials = '';
                                        if (auth()->user()->name) {
                                            $names = explode(' ', auth()->user()->name);
                                            $initials = strtoupper(substr($names[0], 0, 1));
                                            if (isset($names[1])) {
                                                $initials .= strtoupper(substr($names[1], 0, 1));
                                            } else {
                                                $initials .= strtoupper(substr($names[0], 1, 1));
                                            }
                                        }
                                    @endphp
                                    <span class="text-white font-black text-xs">{{ $initials }}</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p
                                        class="text-sm font-bold text-white truncate group-hover:text-primary transition-colors">
                                        {{ auth()->user()->name }}
                                    </p>
                                    <p class="text-[10px] text-gray-500 truncate uppercase mt-0.5 tracking-tighter">
                                        {{ auth()->user()->role }}
                                    </p>
                                </div>
                            </div>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="mt-4">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center justify-center px-4 py-2.5 text-xs font-bold text-gray-500 hover:text-red-500 hover:bg-red-500/10 rounded-xl transition-all border border-transparent hover:border-red-500/20">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                    </path>
                                </svg>
                                CERRAR SESIÓN
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-surface border-b border-gray-800 h-16 flex items-center justify-between px-6 z-30">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="lg:hidden mr-4 text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    @isset($header)
                        {{ $header }}
                    @else
                        <h1 class="text-xl md:text-2xl font-bold text-white tracking-tight">{{ $title ?? 'Dashboard' }}</h1>
                    @endisset
                </div>
                <div class="hidden sm:flex items-center space-x-4">
                    <div class="bg-dark/50 px-3 py-1.5 rounded-full border border-gray-800">
                        <span
                            class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">{{ now()->translatedFormat('l, d F') }}</span>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-dark p-4 md:p-8">
                <div class="max-w-7xl mx-auto h-full text-gray-200">
                    @if (session()->has('message') || session()->has('success'))
                        <div
                            class="mb-6 bg-emerald-500/10 border border-emerald-500/50 text-emerald-400 px-4 py-3 rounded-2xl flex items-center shadow-lg shadow-emerald-500/5 anim-fade-in">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-sm font-medium">{{ session('message') ?? session('success') }}</span>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    @livewireScripts
</body>

</html>