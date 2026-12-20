@extends('layouts.public')

@section('title', 'SmartStudent — Modern Student Academic Management System')

@section('content')
    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-indigo-950 to-indigo-900 text-white">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
            <div class="grid items-center gap-12 lg:grid-cols-2">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-indigo-400/30 bg-indigo-500/20 px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-indigo-200">
                        {{ $institutionName }}
                    </span>
                    <h1 class="mt-5 text-4xl font-extrabold tracking-tight sm:text-5xl lg:leading-tight">
                        Manage Every Academic Milestone in One Unified Portal.
                    </h1>
                    <p class="mt-5 text-lg text-indigo-100/90 leading-relaxed">
                        SmartStudent connects students, lecturers, and university administrators through online course registration, real-time GPA tracking, assignment submissions, attendance monitoring, and examination schedules.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ route('login') }}" class="rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-indigo-900 shadow-lg hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-900 transition">
                            Access Academic Portal
                        </a>
                        @guest
                            <a href="{{ route('register') }}" class="rounded-xl border border-emerald-300/60 bg-emerald-600/90 px-6 py-3.5 text-sm font-bold text-white shadow-lg hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-300 transition">
                                Student Registration
                            </a>
                        @endguest
                        <a href="{{ route('features') }}" class="rounded-xl border border-indigo-300/40 bg-indigo-800/40 px-6 py-3.5 text-sm font-semibold text-white hover:bg-indigo-800/70 transition">
                            Explore Modules
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/10 p-6 backdrop-blur-md shadow-2xl">
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-indigo-200">Live Campus Snapshot</h2>
                    <div class="mt-4 grid grid-cols-2 gap-4">
                        <div class="rounded-xl bg-slate-900/60 p-4 border border-white/10">
                            <p class="text-xs text-indigo-200">Registered Students</p>
                            <p class="mt-1 text-3xl font-extrabold text-white">{{ number_format($stats['students']) }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-900/60 p-4 border border-white/10">
                            <p class="text-xs text-indigo-200">Faculty Lecturers</p>
                            <p class="mt-1 text-3xl font-extrabold text-white">{{ number_format($stats['lecturers']) }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-900/60 p-4 border border-white/10">
                            <p class="text-xs text-indigo-200">Active Courses</p>
                            <p class="mt-1 text-3xl font-extrabold text-white">{{ number_format($stats['courses']) }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-900/60 p-4 border border-white/10">
                            <p class="text-xs text-indigo-200">Academic Departments</p>
                            <p class="mt-1 text-3xl font-extrabold text-white">{{ number_format($stats['departments']) }}</p>
                        </div>
                    </div>
                    <div class="mt-5 rounded-xl bg-emerald-500/15 border border-emerald-400/30 p-3.5 text-xs text-emerald-100">
                        Role-based security across Administrator, Lecturer, and Student dashboards with automated GPA/CGPA computation.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Role Pillars -->
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900">Built for Every Campus Role</h2>
            <p class="mt-3 text-slate-600">Dedicated workspaces designed around clarity, efficiency, and academic data integrity.</p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs hover:shadow-md transition">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700 font-bold">ST</div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">Student Portal</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Register semester courses within credit limits, print registration slips, submit assignments, monitor attendance percentages, and view published GPA/CGPA results.
                </p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs hover:shadow-md transition">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 font-bold">LC</div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">Lecturer Workspace</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Upload lecture materials, create assignments, grade student submissions with feedback, record date-wise attendance, and submit CA &amp; exam scores.
                </p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs hover:shadow-md transition">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700 font-bold">AD</div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">Administrator Control</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Manage faculties, departments, programmes, sessions, course assignments, examination timetables, result publication, reports, and database backups.
                </p>
            </article>
        </div>
    </section>
@endsection
