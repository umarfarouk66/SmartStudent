@extends('layouts.portal')

@section('title', 'Course Announcements — SmartStudent')
@section('page-title', 'Course Announcements')

@section('content')
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900">Post Course Announcement</h2>
        <form action="{{ route('lecturer.announcements.store') }}" method="POST" class="mt-4 space-y-3">
            @csrf
            <div class="grid gap-3 sm:grid-cols-2">
                <select name="course_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Select Assigned Course</option>
                    @foreach ($courses as $c)
                        <option value="{{ $c->id }}">{{ $c->code }} &mdash; {{ $c->title }}</option>
                    @endforeach
                </select>
                <input name="title" type="text" placeholder="Announcement Title" required class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <textarea name="content" rows="3" placeholder="Message for students enrolled in this course..." required class="block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm"></textarea>
            <button type="submit" class="rounded-xl bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Publish &amp; Notify Enrolled Students</button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse ($announcements as $ann)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center gap-2">
                    @if ($ann->course)
                        <span class="rounded bg-indigo-50 px-2 py-0.5 font-mono text-xs font-bold text-indigo-700">{{ $ann->course->code }}</span>
                    @else
                        <span class="rounded bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-700">{{ ucfirst($ann->target_role) }}</span>
                    @endif
                </div>
                <h3 class="mt-2 text-base font-bold text-slate-900">{{ $ann->title }}</h3>
                <p class="mt-1 text-sm text-slate-600">{{ $ann->content }}</p>
                <p class="mt-2 text-xs text-slate-400">By {{ $ann->author->name }} &bull; {{ $ann->published_at?->diffForHumans() }}</p>
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500">No announcements yet.</div>
        @endforelse
        {{ $announcements->links() }}
    </div>
@endsection
