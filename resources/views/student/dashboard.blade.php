@extends('layouts.portal')

@section('title', 'Student Dashboard — SmartStudent')
@section('page-title', 'Student Academic Dashboard')

@section('content')
    <div class="mb-6 rounded-2xl border border-indigo-200 bg-gradient-to-r from-indigo-900 to-indigo-700 p-6 text-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-200">{{ $student->matric_number }} &bull; {{ $student->level->name }}</p>
                <h2 class="mt-1 text-2xl font-extrabold">Welcome, {{ $student->user->name }}</h2>
                <p class="mt-1 text-sm text-indigo-100">{{ $student->programme->name }} &mdash; {{ $student->department->name }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('student.registration') }}" class="rounded-xl bg-white px-4 py-2 text-xs font-bold text-indigo-900 hover:bg-indigo-50">Course Registration</a>
                <a href="{{ route('student.results') }}" class="rounded-xl border border-indigo-300/40 bg-indigo-800/50 px-4 py-2 text-xs font-bold text-white hover:bg-indigo-800">Check Results</a>
            </div>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Cumulative GPA</p>
            <p class="mt-2 text-3xl font-extrabold text-indigo-700">{{ number_format($cgpa, 2) }}</p>
            <p class="mt-1 text-xs text-slate-500">On 5.00 scale</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Registered Courses</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $registeredCourses->count() }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $totalUnits }} Credit Units this semester</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Attendance Rate</p>
            <p class="mt-2 text-3xl font-extrabold {{ $attendanceRate >= 75 ? 'text-emerald-700' : 'text-rose-700' }}">{{ $attendanceRate }}%</p>
            <p class="mt-1 text-xs text-slate-500">Current semester average</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pending Assignments</p>
            <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ $pendingAssignments->count() }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $unreadNotificationsCount }} unread notification(s)</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-base font-bold text-slate-900">Upcoming Examinations</h2>
                <a href="{{ route('student.timetable') }}" class="text-xs font-semibold text-indigo-700 hover:underline">Full Timetable</a>
            </div>
            <div class="space-y-3">
                @forelse ($upcomingExams as $exam)
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-3">
                        <p class="font-bold text-xs text-indigo-800">{{ $exam->course->code }} &mdash; {{ $exam->course->title }}</p>
                        <p class="mt-1 text-xs text-slate-600">{{ $exam->exam_date->format('D, M d, Y') }} &bull; {{ substr($exam->start_time, 0, 5) }}</p>
                        <p class="text-xs text-slate-500">Venue: {{ $exam->venue }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No upcoming exams scheduled.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-base font-bold text-slate-900">Pending Assignments</h2>
                <a href="{{ route('student.assignments') }}" class="text-xs font-semibold text-indigo-700 hover:underline">View All</a>
            </div>
            <div class="space-y-3">
                @forelse ($pendingAssignments as $assign)
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-3">
                        <p class="text-xs font-bold text-slate-900">{{ $assign->course->code }}: {{ $assign->title }}</p>
                        <p class="mt-1 text-xs text-amber-700">Due: {{ $assign->deadline->format('M d, Y H:i') }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">You have no pending assignments.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-base font-bold text-slate-900">Recent Announcements</h2>
                <a href="{{ route('student.notifications') }}" class="text-xs font-semibold text-indigo-700 hover:underline">Notifications</a>
            </div>
            <div class="space-y-3">
                @forelse ($announcements as $ann)
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-3">
                        <p class="text-xs font-bold text-slate-900">{{ $ann->title }}</p>
                        <p class="mt-1 text-xs text-slate-600 line-clamp-2">{{ $ann->content }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No announcements.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
