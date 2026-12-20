@extends('layouts.portal')

@section('title', 'Examination Timetable — SmartStudent')
@section('page-title', 'My Examination Timetable')

@section('content')
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Exam Date</th>
                        <th class="px-4 py-3">Time</th>
                        <th class="px-4 py-3">Course</th>
                        <th class="px-4 py-3">Venue</th>
                        <th class="px-4 py-3">Invigilator &amp; Instructions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($exams as $exam)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $exam->exam_date->format('D, M d, Y') }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ substr($exam->start_time, 0, 5) }} &ndash; {{ substr($exam->end_time, 0, 5) }}</td>
                            <td class="px-4 py-3">
                                <p class="font-mono text-xs font-bold text-indigo-800">{{ $exam->course->code }}</p>
                                <p class="font-medium text-slate-900">{{ $exam->course->title }}</p>
                            </td>
                            <td class="px-4 py-3 font-semibold text-emerald-700">{{ $exam->venue }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">
                                <p><strong>Invigilator:</strong> {{ $exam->invigilator ?? 'Assigned Staff' }}</p>
                                @if ($exam->instructions)
                                    <p class="mt-0.5 text-slate-500">{{ $exam->instructions }}</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No examinations scheduled for your registered courses yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
