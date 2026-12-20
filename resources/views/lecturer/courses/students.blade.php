@extends('layouts.portal')

@section('title', $course->code.' Students — SmartStudent')
@section('page-title', $course->code.' — Registered Students')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('lecturer.courses') }}" class="text-sm font-medium text-indigo-700 hover:underline">&larr; Back to My Courses</a>
        <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-800">{{ $registrations->count() }} Registered Student(s)</span>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Matric Number</th>
                    <th class="px-4 py-3">Full Name</th>
                    <th class="px-4 py-3">Department</th>
                    <th class="px-4 py-3">Level</th>
                    <th class="px-4 py-3">Email</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($registrations as $reg)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-indigo-800">{{ $reg->student->matric_number }}</td>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $reg->student->user->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $reg->student->department->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $reg->student->level->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $reg->student->user->email }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No students have registered for this course yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
