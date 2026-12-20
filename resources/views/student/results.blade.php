@extends('layouts.portal')

@section('title', 'Check Results — SmartStudent')
@section('page-title', 'Published Examination Results')

@section('content')
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Semester GPA</p>
            <p class="mt-1 text-3xl font-extrabold text-indigo-700">{{ number_format($semesterGpa, 2) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Cumulative GPA (CGPA)</p>
            <p class="mt-1 text-3xl font-extrabold text-emerald-700">{{ number_format($cgpa, 2) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Total Credit Units</p>
            <p class="mt-1 text-3xl font-extrabold text-slate-900">{{ $totalUnits }}</p>
        </div>
    </div>

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('student.results') }}" class="flex items-center gap-2">
            <select name="semester_id" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                <option value="">All Semesters (Cumulative)</option>
                @foreach ($semesters as $sem)
                    <option value="{{ $sem->id }}" @selected($selectedSemesterId == $sem->id)>
                        {{ $sem->academicSession->name }} &bull; {{ $sem->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>

        <a href="{{ route('student.results.slip', ['semester_id' => $selectedSemesterId]) }}" class="rounded-xl bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-800">
            Print / Download Result Report
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Course Code</th>
                        <th class="px-4 py-3">Course Title</th>
                        <th class="px-4 py-3">Term</th>
                        <th class="px-4 py-3">Units</th>
                        <th class="px-4 py-3">CA</th>
                        <th class="px-4 py-3">Exam</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Grade</th>
                        <th class="px-4 py-3">Remark</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($filteredResults as $res)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs font-bold text-indigo-800">{{ $res->course->code }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $res->course->title }}</td>
                            <td class="px-4 py-3 text-xs text-slate-500">{{ $res->semester->academicSession->name }} ({{ $res->semester->name }})</td>
                            <td class="px-4 py-3">{{ $res->course->credit_units }}</td>
                            <td class="px-4 py-3">{{ $res->ca_score }}</td>
                            <td class="px-4 py-3">{{ $res->exam_score }}</td>
                            <td class="px-4 py-3 font-bold">{{ $res->total_score }}</td>
                            <td class="px-4 py-3 font-extrabold text-indigo-700">{{ $res->grade }}</td>
                            <td class="px-4 py-3 text-xs font-semibold text-slate-600">{{ $res->remark }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="px-4 py-8 text-center text-slate-500">No published results available yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
