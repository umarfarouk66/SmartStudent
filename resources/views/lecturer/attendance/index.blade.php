@extends('layouts.portal')

@section('title', 'Manage Attendance — SmartStudent')
@section('page-title', 'Course Attendance Monitoring')

@section('content')
    <form method="GET" action="{{ route('lecturer.attendance') }}" class="mb-6 flex flex-wrap items-center gap-3">
        <select name="course_id" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
            @forelse ($courses as $c)
                <option value="{{ $c->id }}" @selected($selectedCourseId == $c->id)>{{ $c->code }} &mdash; {{ $c->title }}</option>
            @empty
                <option value="">No assigned courses</option>
            @endforelse
        </select>
        <input type="date" name="attendance_date" value="{{ $attendanceDate }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
        <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Load Roll</button>
    </form>

    @if ($selectedCourseId && $registrations->isNotEmpty())
        <form action="{{ route('lecturer.attendance.save') }}" method="POST" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            @csrf
            <input type="hidden" name="course_id" value="{{ $selectedCourseId }}">
            <input type="hidden" name="attendance_date" value="{{ $attendanceDate }}">

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Matric No.</th>
                            <th class="px-4 py-3">Student</th>
                            <th class="px-4 py-3">Overall Rate</th>
                            <th class="px-4 py-3">Status ({{ $attendanceDate }})</th>
                            <th class="px-4 py-3">Remarks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($registrations as $reg)
                            @php
                                $rec = $existingAttendance->get($reg->student_id);
                                $stat = $attendanceStats[$reg->student_id] ?? ['total' => 0, 'attended' => 0, 'percentage' => 100];
                            @endphp
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $reg->student->matric_number }}</td>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $reg->student->user->name }}</td>
                                <td class="px-4 py-3 text-xs">
                                    <span class="font-bold {{ $stat['percentage'] >= 75 ? 'text-emerald-700' : 'text-rose-700' }}">{{ $stat['percentage'] }}%</span>
                                    <span class="text-slate-400">({{ $stat['attended'] }}/{{ $stat['total'] }})</span>
                                </td>
                                <td class="px-4 py-3">
                                    <select name="records[{{ $reg->student_id }}][status]" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm">
                                        @foreach (['present', 'absent', 'late', 'excused'] as $st)
                                            <option value="{{ $st }}" @selected(($rec?->status ?? 'present') === $st)>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" name="records[{{ $reg->student_id }}][remarks]" value="{{ $rec?->remarks }}" placeholder="Optional note"
                                        class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end border-t border-slate-200 bg-slate-50 px-6 py-4">
                <button type="submit" class="rounded-xl bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">
                    Save Attendance for {{ $attendanceDate }}
                </button>
            </div>
        </form>
    @else
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500">
            Select an assigned course with enrolled students to record attendance.
        </div>
    @endif
@endsection
