<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — SmartStudent')</title>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif
</head>
@php
    $user = auth()->user();
    $roleName = $user?->role?->name;
    $unreadCount = \App\Models\Notification::where('user_id', $user->id)->whereNull('read_at')->count();
    $activeSem = \App\Models\Semester::current();

    $navItems = match($roleName) {
        'admin' => [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard'],
            ['label' => 'Manage Students', 'route' => 'admin.students.index', 'match' => 'admin.students.*'],
            ['label' => 'Manage Lecturers', 'route' => 'admin.lecturers.index', 'match' => 'admin.lecturers.*'],
            ['label' => 'Manage Departments', 'route' => 'admin.departments.index', 'match' => 'admin.departments.*'],
            ['label' => 'Manage Courses', 'route' => 'admin.courses.index', 'match' => 'admin.courses.*'],
            ['label' => 'Academic Sessions', 'route' => 'admin.sessions.index', 'match' => 'admin.sessions.*'],
            ['label' => 'Manage Results', 'route' => 'admin.results.index', 'match' => 'admin.results.*'],
            ['label' => 'Examination Timetable', 'route' => 'admin.exams.index', 'match' => 'admin.exams.*'],
            ['label' => 'Announcements', 'route' => 'admin.announcements.index', 'match' => 'admin.announcements.*'],
            ['label' => 'Reports', 'route' => 'admin.reports', 'match' => 'admin.reports*'],
            ['label' => 'Settings', 'route' => 'admin.settings', 'match' => 'admin.settings*'],
        ],
        'lecturer' => [
            ['label' => 'Dashboard', 'route' => 'lecturer.dashboard', 'match' => 'lecturer.dashboard'],
            ['label' => 'My Courses', 'route' => 'lecturer.courses', 'match' => 'lecturer.courses*'],
            ['label' => 'Course Materials', 'route' => 'lecturer.materials', 'match' => 'lecturer.materials*'],
            ['label' => 'Manage Assignments', 'route' => 'lecturer.assignments', 'match' => 'lecturer.assignments*'],
            ['label' => 'Student Submissions', 'route' => 'lecturer.submissions', 'match' => 'lecturer.submissions*'],
            ['label' => 'Upload Results', 'route' => 'lecturer.results', 'match' => 'lecturer.results*'],
            ['label' => 'Manage Attendance', 'route' => 'lecturer.attendance', 'match' => 'lecturer.attendance*'],
            ['label' => 'Announcements', 'route' => 'lecturer.announcements', 'match' => 'lecturer.announcements*'],
            ['label' => 'Profile', 'route' => 'lecturer.profile', 'match' => 'lecturer.profile*'],
        ],
        default => [
            ['label' => 'Dashboard', 'route' => 'student.dashboard', 'match' => 'student.dashboard'],
            ['label' => 'My Profile', 'route' => 'student.profile', 'match' => 'student.profile*'],
            ['label' => 'Course Registration', 'route' => 'student.registration', 'match' => 'student.registration*'],
            ['label' => 'My Courses', 'route' => 'student.courses', 'match' => 'student.courses*'],
            ['label' => 'Check Results', 'route' => 'student.results', 'match' => 'student.results*'],
            ['label' => 'Examination Timetable', 'route' => 'student.timetable', 'match' => 'student.timetable*'],
            ['label' => 'Assignments', 'route' => 'student.assignments', 'match' => 'student.assignments*'],
            ['label' => 'Attendance', 'route' => 'student.attendance', 'match' => 'student.attendance*'],
            ['label' => 'Notifications', 'route' => 'student.notifications', 'match' => 'student.notifications*', 'badge' => $unreadCount],
        ],
    };
@endphp
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <a href="#portal-main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-indigo-700 focus:px-4 focus:py-2 focus:text-white">
        Skip to content
    </a>

    <div class="flex min-h-screen">
        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebar-backdrop" class="no-print fixed inset-0 z-30 hidden bg-slate-900/50 lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="portal-sidebar" aria-label="Portal Navigation"
            class="no-print fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-slate-900 text-slate-100 transition-transform duration-200 lg:static lg:translate-x-0">
            <div class="flex items-center justify-between border-b border-slate-800 px-5 py-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 font-bold text-white shadow-sm">S</span>
                    <div>
                        <span class="block text-sm font-bold tracking-tight text-white">SmartStudent</span>
                        <span class="block text-[11px] uppercase tracking-wider text-indigo-300">{{ ucfirst($roleName ?? 'Portal') }}</span>
                    </div>
                </a>
                <button type="button" id="sidebar-close" aria-label="Close sidebar" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                       @if($active) aria-current="page" @endif
                       class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ $active ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>{{ $item['label'] }}</span>
                        @if (!empty($item['badge']) && $item['badge'] > 0)
                            <span class="rounded-full bg-rose-500 px-2 py-0.5 text-xs font-bold text-white">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-slate-800 p-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-800/80 px-3.5 py-2.5 text-sm font-medium text-slate-200 hover:bg-rose-600 hover:border-rose-600 hover:text-white transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex flex-1 flex-col min-w-0">
            <!-- Topbar -->
            <header class="no-print sticky top-0 z-20 flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button" id="sidebar-open" aria-label="Open navigation menu" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-lg font-bold text-slate-900 sm:text-xl">@yield('page-title', 'Dashboard')</h1>
                        @if ($activeSem)
                            <p class="text-xs text-slate-500">
                                Active Term: <span class="font-medium text-indigo-700">{{ $activeSem->academicSession->name }} &bull; {{ $activeSem->name }}</span>
                            </p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @if ($roleName === 'student')
                        <a href="{{ route('student.notifications') }}" aria-label="Notifications" class="relative rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                            </svg>
                            @if ($unreadCount > 0)
                                <span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-600 text-[10px] font-bold text-white">{{ $unreadCount }}</span>
                            @endif
                        </a>
                    @endif

                    <div class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5">
                        @if ($user->avatar)
                            <img src="{{ asset('storage/'.$user->avatar) }}" alt="{{ $user->name }}" class="h-7 w-7 rounded-full object-cover">
                        @else
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-indigo-700 text-xs font-bold text-white">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                        @endif
                        <div class="hidden sm:block text-left">
                            <p class="text-xs font-semibold text-slate-800 leading-tight">{{ $user->name }}</p>
                            <p class="text-[11px] text-slate-500">{{ ucfirst($roleName ?? 'User') }}</p>
                        </div>
                    </div>
                </div>
            </header>

            <main id="portal-main" class="flex-1 p-4 sm:p-6 lg:p-8">
                @include('partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('portal-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const openBtn = document.getElementById('sidebar-open');
        const closeBtn = document.getElementById('sidebar-close');

        function toggleSidebar(open) {
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('-translate-x-full', !open);
            backdrop.classList.toggle('hidden', !open);
        }

        openBtn?.addEventListener('click', () => toggleSidebar(true));
        closeBtn?.addEventListener('click', () => toggleSidebar(false));
        backdrop?.addEventListener('click', () => toggleSidebar(false));
    </script>
    @stack('scripts')
</body>
</html>
