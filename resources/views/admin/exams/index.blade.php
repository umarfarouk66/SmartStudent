@extends('layouts.portal')

@section('title', 'Examination Timetable — SmartStudent')
@section('page-title', 'Examination Timetable Management')

@section('content')
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900">Schedule Examination</h2>
        <form action="{{ route('admin.exams.store') }}" method="POST" class="mt-4 grid gap-3 sm:grid-cols-3">
            @csrf
            <select name="course_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Select Course</option>
                @foreach ($courses as $c)
                    <option value="{{ $c->id }}">{{ $c->code }} &mdash; {{ $c->title }}</option>
                @endforeach
            </select>
            <select name="semester_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                @foreach ($semesters as $sem)
                    <option value="{{ $sem->id }}" @selected($selectedSemesterId == $sem->id)>{{ $sem->academicSession->name }} &bull; {{ $sem->name }}</option>
                @endforeach
            </select>
            <input name="exam_date" type="date" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input name="start_time" type="time" value="09:00" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input name="end_time" type="time" value="11:00" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input name="venue" type="text" placeholder="Venue (e.g. LT 1)" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input name="invigilator" type="text" placeholder="Invigilator Name" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input name="instructions" type="text" placeholder="Special Instructions" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="rounded-xl bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-800">Save &amp; Notify Students</button>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Date &amp; Time</th>
                        <th class="px-4 py-3">Course</th>
                        <th class="px-4 py-3">Venue</th>
                        <th class="px-4 py-3">Invigilator</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($timetables as $exam)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900">{{ $exam->exam_date->format('D, M d, Y') }}</p>
                                <p class="text-xs text-slate-500">{{ substr($exam->start_time, 0, 5) }} &ndash; {{ substr($exam->end_time, 0, 5) }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-bold text-indigo-800">{{ $exam->course->code }}</p>
                                <p class="text-xs text-slate-600">{{ $exam->course->title }}</p>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $exam->venue }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $exam->invigilator ?? 'TBD' }}</td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('admin.exams.destroy', $exam) }}" method="POST" onsubmit="return confirm('Remove this exam schedule?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No examinations scheduled for this semester.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
