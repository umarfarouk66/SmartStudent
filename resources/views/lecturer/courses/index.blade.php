@extends('layouts.portal')

@section('title', 'My Courses — SmartStudent')
@section('page-title', 'My Assigned Courses')

@section('content')
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Course Code</th>
                        <th class="px-4 py-3">Course Title</th>
                        <th class="px-4 py-3">Department / Level</th>
                        <th class="px-4 py-3">Session / Semester</th>
                        <th class="px-4 py-3">Enrolled</th>
                        <th class="px-4 py-3 text-right">Quick Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($assignments as $ca)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs font-bold text-indigo-800">{{ $ca->course->code }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $ca->course->title }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $ca->course->department->code }} &bull; {{ $ca->course->level->name }}</td>
                            <td class="px-4 py-3 text-xs text-slate-500">{{ $ca->semester->academicSession->name }} ({{ $ca->semester->name }})</td>
                            <td class="px-4 py-3 font-bold">{{ $enrolledCounts[$ca->id] ?? 0 }}</td>
                            <td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('lecturer.courses.students', $ca->course) }}" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium hover:bg-slate-50">Students</a>
                                <a href="{{ route('lecturer.attendance', ['course_id' => $ca->course_id]) }}" class="rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">Attendance</a>
                                <a href="{{ route('lecturer.results', ['course_id' => $ca->course_id]) }}" class="rounded-lg border border-indigo-200 bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">Scores</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No courses assigned to your account yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
