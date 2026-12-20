@extends('layouts.portal')

@section('title', 'Academic Reports — SmartStudent')
@section('page-title', 'Academic Reports & Analytics')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.reports') }}" class="flex items-center gap-2">
            <select name="semester_id" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                @foreach ($semesters as $sem)
                    <option value="{{ $sem->id }}" @selected($selectedSemester && $selectedSemester->id === $sem->id)>
                        {{ $sem->academicSession->name }} &bull; {{ $sem->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Generate View</button>
        </form>

        <div class="flex gap-2">
            <a href="{{ route('admin.reports.export', ['type' => 'enrollment']) }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Export Students CSV
            </a>
            <a href="{{ route('admin.reports.export', ['type' => 'results', 'semester_id' => $selectedSemester?->id]) }}" class="rounded-xl bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-800">
                Export Results CSV
            </a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-3">Enrollment by Department</h2>
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="py-2">Department</th>
                        <th class="py-2">Students</th>
                        <th class="py-2">Lecturers</th>
                        <th class="py-2">Courses</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($departmentEnrollment as $dept)
                        <tr>
                            <td class="py-2.5 font-medium">{{ $dept->name }} ({{ $dept->code }})</td>
                            <td class="py-2.5">{{ $dept->students_count }}</td>
                            <td class="py-2.5">{{ $dept->lecturers_count }}</td>
                            <td class="py-2.5">{{ $dept->courses_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-3">Grade Distribution (Selected Term)</h2>
            @if ($gradeDistribution->isNotEmpty())
                <div class="grid grid-cols-3 gap-3">
                    @foreach ($gradeDistribution as $grade => $count)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-center">
                            <span class="block text-xl font-extrabold text-indigo-700">{{ $grade }}</span>
                            <span class="text-xs text-slate-600">{{ $count }} result(s)</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-500">No results recorded for this semester yet.</p>
            @endif
        </div>
    </div>

    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900 mb-3">Course Registration &amp; Attendance Summary</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="py-2 pr-4">Course</th>
                        <th class="py-2 pr-4">Department</th>
                        <th class="py-2">Registered Students</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($courseStats as $cs)
                        <tr>
                            <td class="py-2.5 pr-4 font-semibold">{{ $cs->code }} &mdash; {{ $cs->title }}</td>
                            <td class="py-2.5 pr-4 text-slate-600">{{ $cs->department->code }}</td>
                            <td class="py-2.5 font-bold">{{ $cs->registered_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
