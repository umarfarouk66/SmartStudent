@extends('layouts.portal')

@section('title', 'Student Submissions — SmartStudent')
@section('page-title', 'Assignment Submissions & Grading')

@section('content')
    <form method="GET" action="{{ route('lecturer.submissions') }}" class="mb-5 flex flex-wrap items-center gap-2">
        <select name="assignment_id" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
            <option value="">All My Assignments</option>
            @foreach ($assignments as $a)
                <option value="{{ $a->id }}" @selected($assignmentId == $a->id)>{{ $a->course->code }} &mdash; {{ $a->title }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Filter</button>
    </form>

    <div class="space-y-4">
        @forelse ($submissions as $sub)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="space-y-1 max-w-2xl">
                        <div class="flex items-center gap-2">
                            <span class="rounded bg-indigo-50 px-2 py-0.5 font-mono text-xs font-bold text-indigo-700">{{ $sub->assignment->course->code }}</span>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $sub->status === 'graded' ? 'bg-emerald-50 text-emerald-700' : ($sub->status === 'late' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                                {{ ucfirst($sub->status) }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">{{ $sub->student->user->name }} ({{ $sub->student->matric_number }})</h3>
                        <p class="text-xs text-slate-500">Assignment: {{ $sub->assignment->title }} &bull; Submitted {{ $sub->submitted_at->format('M d, Y H:i') }}</p>
                        @if ($sub->submission_text)
                            <p class="mt-2 rounded-xl bg-slate-50 p-3 text-sm text-slate-700 border border-slate-100">{{ $sub->submission_text }}</p>
                        @endif
                        @if ($sub->file_path)
                            <a href="{{ route('files.submission', $sub) }}" class="mt-2 inline-block text-xs font-semibold text-indigo-700 hover:underline">
                                Download Attached File: {{ $sub->file_name }}
                            </a>
                        @endif
                    </div>

                    <form action="{{ route('lecturer.submissions.grade', $sub) }}" method="POST" class="w-full sm:w-72 rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-2.5">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700">Score (Max: {{ $sub->assignment->max_score }})</label>
                            <input name="score" type="number" step="0.5" min="0" max="{{ $sub->assignment->max_score }}" value="{{ $sub->score }}" required
                                class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700">Feedback</label>
                            <textarea name="feedback" rows="2" placeholder="Constructive feedback..." class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs">{{ $sub->feedback }}</textarea>
                        </div>
                        <button type="submit" class="w-full rounded-lg bg-indigo-700 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-800">
                            {{ $sub->status === 'graded' ? 'Update Grade' : 'Save Grade' }}
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500">No student submissions found yet.</div>
        @endforelse
        {{ $submissions->links() }}
    </div>
@endsection
