@extends('layouts.portal')

@section('title', 'Upload Results — SmartStudent')
@section('page-title', 'Upload Assessment & Examination Scores')

@section('content')
    <form method="GET" action="{{ route('lecturer.results') }}" class="mb-6 flex flex-wrap items-center gap-3">
        <select name="course_id" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
            @forelse ($courses as $c)
                <option value="{{ $c->id }}" @selected($selectedCourseId == $c->id)>{{ $c->code }} &mdash; {{ $c->title }}</option>
            @empty
                <option value="">No assigned courses</option>
            @endforelse
        </select>
        <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Load Class List</button>
    </form>

    @if ($selectedCourseId && $registrations->isNotEmpty())
        <form action="{{ route('lecturer.results.save') }}" method="POST" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            @csrf
            <input type="hidden" name="course_id" value="{{ $selectedCourseId }}">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Matric No.</th>
                            <th class="px-4 py-3">Student Name</th>
                            <th class="px-4 py-3">CA (0&ndash;{{ $caMax }})</th>
                            <th class="px-4 py-3">Exam (0&ndash;{{ $examMax }})</th>
                            <th class="px-4 py-3">Total / Grade</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($registrations as $reg)
                            @php $res = $existingResults->get($reg->student_id); $locked = $res && $res->status === 'published'; @endphp
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $reg->student->matric_number }}</td>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $reg->student->user->name }}</td>
                                <td class="px-4 py-3">
                                    <input type="number" step="0.01" min="0" max="{{ $caMax }}"
                                        name="scores[{{ $reg->student_id }}][ca_score]"
                                        value="{{ $res?->ca_score ?? 0 }}"
                                        {{ $locked ? 'readonly' : '' }}
                                        class="w-24 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm {{ $locked ? 'bg-slate-100' : '' }}">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" step="0.01" min="0" max="{{ $examMax }}"
                                        name="scores[{{ $reg->student_id }}][exam_score]"
                                        value="{{ $res?->exam_score ?? 0 }}"
                                        {{ $locked ? 'readonly' : '' }}
                                        class="w-24 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm {{ $locked ? 'bg-slate-100' : '' }}">
                                </td>
                                <td class="px-4 py-3 font-bold">
                                    @if ($res)
                                        {{ $res->total_score }} (<span class="text-indigo-700">{{ $res->grade }}</span>)
                                    @else
                                        &mdash;
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs uppercase font-semibold">{{ $res?->status ?? 'Pending' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4">
                <button type="submit" name="action_mode" value="draft" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                    Save Draft
                </button>
                <button type="submit" name="action_mode" value="submit" class="rounded-xl bg-indigo-700 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-800">
                    Submit for Publication
                </button>
            </div>
        </form>
    @else
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500">
            Select an assigned course with registered students to upload scores.
        </div>
    @endif
@endsection
