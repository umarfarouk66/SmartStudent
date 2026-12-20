@extends('layouts.portal')

@section('title', 'Course Registration Slip — SmartStudent')
@section('page-title', 'Course Registration Slip')

@section('content')
    <div class="no-print mb-4 flex items-center justify-between">
        <a href="{{ route('student.registration') }}" class="text-sm font-medium text-indigo-700 hover:underline">&larr; Back to Registration</a>
        <button type="button" onclick="window.print()" class="rounded-xl bg-indigo-700 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-800">
            Print / Save as PDF
        </button>
    </div>

    <div class="print-container mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white p-8 shadow-xs">
        <div class="border-b-2 border-slate-900 pb-4 text-center">
            <h2 class="text-2xl font-extrabold uppercase tracking-wide text-slate-900">{{ $institutionName }}</h2>
            <p class="text-sm font-semibold text-indigo-700">Official Semester Course Registration Slip</p>
            @if ($currentSemester)
                <p class="text-xs text-slate-600 mt-1">{{ $currentSemester->academicSession->name }} Academic Session &bull; {{ $currentSemester->name }}</p>
            @endif
        </div>

        <div class="mt-6 grid gap-3 sm:grid-cols-2 text-sm">
            <div><span class="text-slate-500">Student Name:</span> <strong>{{ $student->user->name }}</strong></div>
            <div><span class="text-slate-500">Matric Number:</span> <strong class="font-mono">{{ $student->matric_number }}</strong></div>
            <div><span class="text-slate-500">Department:</span> <strong>{{ $student->department->name }}</strong></div>
            <div><span class="text-slate-500">Programme:</span> <strong>{{ $student->programme->name }}</strong></div>
            <div><span class="text-slate-500">Level:</span> <strong>{{ $student->level->name }}</strong></div>
            <div><span class="text-slate-500">Total Units:</span> <strong>{{ $totalUnits }} Credit Units</strong></div>
        </div>

        <table class="mt-6 w-full border-collapse border border-slate-300 text-left text-sm">
            <thead class="bg-slate-100 text-xs uppercase">
                <tr>
                    <th class="border border-slate-300 px-3 py-2">S/N</th>
                    <th class="border border-slate-300 px-3 py-2">Course Code</th>
                    <th class="border border-slate-300 px-3 py-2">Course Title</th>
                    <th class="border border-slate-300 px-3 py-2">Units</th>
                    <th class="border border-slate-300 px-3 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($registrations as $idx => $reg)
                    <tr>
                        <td class="border border-slate-300 px-3 py-2">{{ $idx + 1 }}</td>
                        <td class="border border-slate-300 px-3 py-2 font-mono font-bold">{{ $reg->course->code }}</td>
                        <td class="border border-slate-300 px-3 py-2">{{ $reg->course->title }}</td>
                        <td class="border border-slate-300 px-3 py-2">{{ $reg->course->credit_units }}</td>
                        <td class="border border-slate-300 px-3 py-2 uppercase text-xs font-semibold">{{ $reg->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-10 grid grid-cols-2 gap-8 pt-6 text-xs text-slate-600">
            <div class="border-t border-slate-400 pt-2">Student Signature &amp; Date</div>
            <div class="border-t border-slate-400 pt-2">Academic Advisor / HOD Approval</div>
        </div>
    </div>
@endsection
