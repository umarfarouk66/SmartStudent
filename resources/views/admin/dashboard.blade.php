@extends('layouts.portal')

@section('title', 'Admin Dashboard — SmartStudent')
@section('page-title', 'Administrator Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Students</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['students'] }}</p>
            <p class="mt-1 text-xs text-emerald-700 font-medium">{{ $stats['active_students'] }} active accounts</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Academic Staff</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['lecturers'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Across {{ $stats['departments'] }} departments</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Active Courses</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['courses'] }}</p>
            <p class="mt-1 text-xs text-indigo-700 font-medium">{{ $stats['registrations'] }} semester registrations</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Published Results</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['published_results'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $stats['upcoming_exams'] }} scheduled exams</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900">Recently Enrolled Students</h2>
                <a href="{{ route('admin.students.index') }}" class="text-xs font-semibold text-indigo-700 hover:underline">Manage All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="py-2.5 pr-4">Matric No.</th>
                            <th class="py-2.5 pr-4">Student</th>
                            <th class="py-2.5 pr-4">Department</th>
                            <th class="py-2.5 pr-4">Level</th>
                            <th class="py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentStudents as $st)
                            <tr>
                                <td class="py-3 pr-4 font-mono text-xs font-semibold text-slate-700">{{ $st->matric_number }}</td>
                                <td class="py-3 pr-4 font-medium text-slate-900">{{ $st->user->name }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ $st->department->code }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ $st->level->name }}</td>
                                <td class="py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $st->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ ucfirst($st->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-slate-500">No students registered yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h2 class="text-base font-bold text-slate-900">Registration Window</h2>
                @if ($currentSemester)
                    <p class="mt-2 text-sm text-slate-600">{{ $currentSemester->academicSession->name }} &mdash; {{ $currentSemester->name }}</p>
                    <div class="mt-3 flex items-center gap-2">
                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $currentSemester->isRegistrationOpen() ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ $currentSemester->isRegistrationOpen() ? 'Registration Open' : 'Registration Closed' }}
                        </span>
                    </div>
                    <a href="{{ route('admin.sessions.index') }}" class="mt-4 inline-block text-xs font-semibold text-indigo-700 hover:underline">Manage Sessions &amp; Windows &rarr;</a>
                @else
                    <p class="mt-2 text-sm text-amber-700">No current semester selected.</p>
                @endif
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-base font-bold text-slate-900">Latest Announcements</h2>
                    <a href="{{ route('admin.announcements.index') }}" class="text-xs font-semibold text-indigo-700 hover:underline">Post New</a>
                </div>
                <div class="space-y-3">
                    @forelse ($recentAnnouncements as $ann)
                        <div class="rounded-xl border border-slate-100 bg-slate-50 p-3">
                            <p class="text-xs font-bold text-slate-900">{{ $ann->title }}</p>
                            <p class="mt-1 text-xs text-slate-500 line-clamp-2">{{ $ann->content }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">No announcements yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
