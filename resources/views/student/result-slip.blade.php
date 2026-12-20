@extends('layouts.portal')

@section('title', 'Result Report — SmartStudent')
@section('page-title', 'Official Result Report')

@section('content')
    <div class="no-print mb-4 flex items-center justify-between">
        <a href="{{ route('student.results', ['semester_id' => $selectedSemester?->id]) }}" class="text-sm font-medium text-indigo-700 hover:underline">&larr; Back to Results</a>
        <button type="button" onclick="window.print()" class="rounded-xl bg-indigo-700 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-800">
            Print / Save as PDF
        </button>
    </div>

    <div class="print-container mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white p-8 shadow-xs">
        <div class="border-b-2 border-slate-900 pb-4 text-center">
            <h2 class="text-2xl font-extrabold uppercase tracking-wide text-slate-900">{{ $institutionName }}</h2>
            <p class="text-sm font-semibold text-indigo-700">Student Academic Result Transcript</p>
            <p class="text-xs text-slate-600 mt-1">
                {{ $selectedSemester ? $selectedSemester->academicSession->name.' — '.$selectedSemester->name : 'Cumulative Academic Record' }}
            </p>
        </div>

        <div class="mt-6 grid gap-3 sm:grid-cols-2 text-sm">
            <div><span class="text-slate-500">Student Name:</span> <strong>{{ $student->user->name }}</strong></div>
            <div><span class="text-slate-500">Matric Number:</span> <strong class="font-mono">{{ $student->matric_number }}</strong></div>
            <div><span class="text-slate-500">Department:</span> <strong>{{ $student->department->name }}</strong></div>
            <div><span class="text-slate-500">Programme:</span> <strong>{{ $student->programme->name }}</strong></div>
            <div><span class="text-slate-500">Level:</span> <strong>{{ $student->level->name }}</strong></div>
            <div><span class="text-slate-500">Total Units:</span> <strong>{{ $totalUnits }}</strong></div>
        </div>

        <table class="mt-6 w-full border-collapse border border-slate-300 text-left text-sm">
            <thead class="bg-slate-100 text-xs uppercase">
                <tr>
                    <th class="border border-slate-300 px-3 py-2">Code</th>
                    <th class="border border-slate-300 px-3 py-2">Course Title</th>
                    <th class="border border-slate-300 px-3 py-2">Units</th>
                    <th class="border border-slate-300 px-3 py-2">CA</th>
                    <th class="border border-slate-300 px-3 py-2">Exam</th>
                    <th class="border border-slate-300 px-3 py-2">Total</th>
                    <th class="border border-slate-300 px-3 py-2">Grade</th>
                    <th class="border border-slate-300 px-3 py-2">GP</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($results as $res)
                    <tr>
                        <td class="border border-slate-300 px-3 py-2 font-mono font-bold">{{ $res->course->code }}</td>
                        <td class="border border-slate-300 px-3 py-2">{{ $res->course->title }}</td>
                        <td class="border border-slate-300 px-3 py-2">{{ $res->course->credit_units }}</td>
                        <td class="border border-slate-300 px-3 py-2">{{ $res->ca_score }}</td>
                        <td class="border border-slate-300 px-3 py-2">{{ $res->exam_score }}</td>
                        <td class="border border-slate-300 px-3 py-2 font-bold">{{ $res->total_score }}</td>
                        <td class="border border-slate-300 px-3 py-2 font-bold">{{ $res->grade }}</td>
                        <td class="border border-slate-300 px-3 py-2">{{ number_format($res->grade_point, 1) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6 flex flex-wrap justify-between gap-4 rounded-xl bg-slate-50 p-4 border border-slate-200 text-sm">
            <div><span class="text-slate-500">Term / Selection GPA:</span> <strong class="text-indigo-700">{{ number_format($gpa, 2) }}</strong></div>
            <div><span class="text-slate-500">Cumulative GPA (CGPA):</span> <strong class="text-emerald-700">{{ number_format($cgpa, 2) }}</strong></div>
            <div><span class="text-slate-500">Generated:</span> <strong>{{ now()->format('M d, Y') }}</strong></div>
        </div>
    </div>
@endsection
