<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SmartStudent — Student Academic Management System')</title>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex flex-col">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-indigo-700 focus:px-4 focus:py-2 focus:text-white">
        Skip to main content
    </a>

    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500 rounded-lg">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-700 text-white font-bold text-lg shadow-sm">
                    S
                </span>
                <div>
                    <span class="block text-lg font-bold tracking-tight text-slate-900">SmartStudent</span>
                    <span class="block text-[11px] font-medium uppercase tracking-wider text-indigo-700">Academic Portal</span>
                </div>
            </a>

            <nav aria-label="Primary Navigation" class="hidden md:flex items-center gap-7 text-sm font-medium">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700' }} transition">Home</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700' }} transition">About SmartStudent</a>
                <a href="{{ route('features') }}" class="{{ request()->routeIs('features') ? 'text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700' }} transition">Features</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700' }} transition">Contact</a>
            </nav>

            <div class="hidden md:flex items-center gap-3">
                @auth
                    <a href="{{ auth()->user()->dashboardRoute() }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-flex items-center rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                        Student Registration
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                        Portal Login
                    </a>
                @endauth
            </div>

            <button type="button" id="mobile-menu-btn" aria-label="Toggle navigation menu" aria-expanded="false"
                class="md:hidden inline-flex items-center justify-center rounded-lg p-2 text-slate-600 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-2">
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">Home</a>
            <a href="{{ route('about') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('about') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">About SmartStudent</a>
            <a href="{{ route('features') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('features') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">Features</a>
            <a href="{{ route('contact') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('contact') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">Contact</a>
            @auth
                <a href="{{ auth()->user()->dashboardRoute() }}" class="block rounded-lg bg-indigo-700 px-3 py-2 text-center text-sm font-semibold text-white">Go to Dashboard</a>
            @else
                <a href="{{ route('register') }}" class="block rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-center text-sm font-semibold text-indigo-700">Student Registration</a>
                <a href="{{ route('login') }}" class="block rounded-lg bg-indigo-700 px-3 py-2 text-center text-sm font-semibold text-white">Portal Login</a>
            @endauth
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-slate-900 text-slate-300 mt-16">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="grid gap-8 md:grid-cols-3">
                <div>
                    <div class="flex items-center gap-2.5 text-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 font-bold">S</span>
                        <span class="text-base font-bold">SmartStudent</span>
                    </div>
                    <p class="mt-3 text-sm text-slate-400 leading-relaxed">
                        A unified university academic management platform built with Laravel MVC and MySQL for students, lecturers, and administrators.
                    </p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Quick Links</h3>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition">About SmartStudent</a></li>
                        <li><a href="{{ route('features') }}" class="hover:text-white transition">System Modules</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact & Support</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Portal Access</h3>
                    <p class="mt-3 text-sm text-slate-400">Access your academic dashboard, register semester courses, and track real-time performance.</p>
                    <a href="{{ route('login') }}" class="mt-4 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 transition">Sign In Now</a>
                </div>
            </div>
            <div class="mt-8 border-t border-slate-800 pt-6 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} SmartStudent Academic Management System. Built for Academic Excellence.
            </div>
        </div>
    </footer>

    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        if (btn && menu) {
            btn.addEventListener('click', () => {
                const expanded = btn.getAttribute('aria-expanded') === 'true';
                btn.setAttribute('aria-expanded', String(!expanded));
                menu.classList.toggle('hidden');
            });
        }
    </script>
</body>
</html>
