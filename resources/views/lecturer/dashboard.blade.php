@extends('layouts.portal')

@section('title', 'Lecturer Dashboard — SmartStudent')
@section('page-title', 'Lecturer Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Assigned Courses (Current Term)</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $assignedCourses->count() }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Enrolled Students</p>
            <p class="mt-2 text-3xl font-extrabold text-indigo-700">{{ $totalStudents }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Submissions Awaiting Grading</p>
            <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ $pendingSubmissionsCount }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900">My Assigned Courses</h2>
                <a href="{{ route('lecturer.courses') }}" class="text-xs font-semibold text-indigo-700 hover:underline">View All</a>
            </div>
            <div class="space-y-3">
                @forelse ($assignedCourses as $course)
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <div>
                            <p class="font-bold text-slate-900">{{ $course->code }} &mdash; {{ $course->title }}</p>
                            <p class="text-xs text-slate-500">{{ $course->department->name }} &bull; {{ $course->level->name }} &bull; {{ $course->credit_units }} Units</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-800">{{ $course->enrolled_count }} Students</span>
                            <a href="{{ route('lecturer.courses.students', $course) }}" class="rounded-lg bg-white border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Class List</a>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No courses assigned for the current semester.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-base font-bold text-slate-900">Announcements</h2>
                <a href="{{ route('lecturer.announcements') }}" class="text-xs font-semibold text-indigo-700 hover:underline">Post</a>
            </div>
            <div class="space-y-3">
                @forelse ($announcements as $ann)
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-3">
                        <p class="text-xs font-bold text-slate-900">{{ $ann->title }}</p>
                        <p class="mt-1 text-xs text-slate-600 line-clamp-2">{{ $ann->content }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">No announcements.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
