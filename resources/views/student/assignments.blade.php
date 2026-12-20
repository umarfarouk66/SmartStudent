@extends('layouts.portal')

@section('title', 'Assignments — SmartStudent')
@section('page-title', 'Course Assignments & Submissions')

@section('content')
    <div class="space-y-5">
        @forelse ($assignments as $assign)
            @php $sub = $submissions->get($assign->id); @endphp
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="lg:col-span-2 space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded bg-indigo-50 px-2.5 py-0.5 font-mono text-xs font-bold text-indigo-700">{{ $assign->course->code }}</span>
                            <span class="text-xs font-semibold {{ $assign->isPastDeadline() ? 'text-rose-600' : 'text-emerald-700' }}">
                                Due: {{ $assign->deadline->format('M d, Y H:i') }}
                            </span>
                            @if ($sub)
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $sub->status === 'graded' ? 'bg-emerald-100 text-emerald-800' : ($sub->status === 'late' ? 'bg-rose-100 text-rose-800' : 'bg-sky-100 text-sky-800') }}">
                                    {{ ucfirst($sub->status) }}
                                </span>
                            @else
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800">Not Submitted</span>
                            @endif
                        </div>

                        <h2 class="text-lg font-bold text-slate-900">{{ $assign->title }}</h2>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $assign->description }}</p>
                        <p class="text-xs text-slate-500">Lecturer: {{ $assign->lecturer->full_name }} &bull; Max Score: {{ $assign->max_score }}</p>

                        @if ($assign->attachment_path)
                            <a href="{{ route('files.assignment', $assign) }}" class="inline-block rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">
                                Download Instructions ({{ $assign->attachment_name }})
                            </a>
                        @endif

                        @if ($sub && $sub->status === 'graded')
                            <div class="mt-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm">
                                <p class="font-bold text-emerald-900">Grade: {{ $sub->score }} / {{ $assign->max_score }}</p>
                                @if ($sub->feedback)
                                    <p class="mt-1 text-emerald-800">Feedback: {{ $sub->feedback }}</p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        @if ($sub && $sub->status === 'graded')
                            <p class="text-xs font-semibold text-slate-600">Graded submissions are locked.</p>
                            @if ($sub->file_path)
                                <a href="{{ route('files.submission', $sub) }}" class="mt-2 inline-block text-xs font-semibold text-indigo-700 hover:underline">View Your Submitted File</a>
                            @endif
                        @else
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                {{ $sub ? 'Update Submission' : 'Submit Assignment' }}
                            </h3>
                            <form action="{{ route('student.assignments.submit', $assign) }}" method="POST" enctype="multipart/form-data" class="space-y-2.5">
                                @csrf
                                <textarea name="submission_text" rows="3" placeholder="Enter your answer or notes..."
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs">{{ $sub?->submission_text }}</textarea>
                                <input name="file" type="file" class="block w-full text-xs text-slate-600">
                                @if ($sub?->file_name)
                                    <p class="text-[11px] text-slate-500">Current file: {{ $sub->file_name }}</p>
                                @endif
                                <button type="submit" class="w-full rounded-lg bg-indigo-700 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-800">
                                    {{ $sub ? 'Resubmit Work' : 'Submit Work' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500">No assignments posted for your registered courses.</div>
        @endforelse
    </div>
@endsection
