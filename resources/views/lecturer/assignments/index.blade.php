@extends('layouts.portal')

@section('title', 'Manage Assignments — SmartStudent')
@section('page-title', 'Manage Course Assignments')

@section('content')
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900">Create New Assignment</h2>
        <form action="{{ route('lecturer.assignments.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 grid gap-3 sm:grid-cols-2">
            @csrf
            <select name="course_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Select Course</option>
                @foreach ($courses as $c)
                    <option value="{{ $c->id }}">{{ $c->code }} &mdash; {{ $c->title }}</option>
                @endforeach
            </select>
            <input name="title" type="text" placeholder="Assignment Title" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input name="max_score" type="number" step="0.5" min="1" max="100" value="20" placeholder="Max Score" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input name="deadline" type="datetime-local" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <textarea name="description" rows="3" placeholder="Assignment instructions and deliverables..." required class="sm:col-span-2 rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Optional Instruction Attachment (PDF/DOC/ZIP, max 10MB)</label>
                <input name="attachment" type="file" class="block w-full rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
            </div>
            <button type="submit" class="sm:col-span-2 rounded-xl bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Publish Assignment &amp; Notify Students</button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse ($assignments as $assign)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <span class="rounded bg-indigo-50 px-2 py-0.5 font-mono text-xs font-bold text-indigo-700">{{ $assign->course->code }}</span>
                        <h3 class="mt-2 text-base font-bold text-slate-900">{{ $assign->title }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ $assign->description }}</p>
                        <p class="mt-2 text-xs text-slate-500">
                            Max Score: <strong>{{ $assign->max_score }}</strong> &bull;
                            Deadline: <strong class="{{ $assign->isPastDeadline() ? 'text-rose-600' : 'text-emerald-700' }}">{{ $assign->deadline->format('M d, Y H:i') }}</strong> &bull;
                            Submissions: <strong>{{ $assign->submissions_count }}</strong>
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('lecturer.submissions', ['assignment_id' => $assign->id]) }}" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">View Submissions</a>
                        <form action="{{ route('lecturer.assignments.destroy', $assign) }}" method="POST" onsubmit="return confirm('Delete assignment?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500">No assignments created yet.</div>
        @endforelse
        {{ $assignments->links() }}
    </div>
@endsection
