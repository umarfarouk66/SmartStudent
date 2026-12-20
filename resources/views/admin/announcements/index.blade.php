@extends('layouts.portal')

@section('title', 'Announcements — SmartStudent')
@section('page-title', 'Publish Academic Announcements')

@section('content')
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900">Create New Announcement</h2>
        <form action="{{ route('admin.announcements.store') }}" method="POST" class="mt-4 space-y-3">
            @csrf
            <div class="grid gap-3 sm:grid-cols-3">
                <input name="title" type="text" placeholder="Announcement Title" required class="sm:col-span-2 rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <select name="target_role" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="all">All Users</option>
                    <option value="student">Students Only</option>
                    <option value="lecturer">Lecturers Only</option>
                </select>
            </div>
            <div class="grid gap-3 sm:grid-cols-3">
                <select name="department_id" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">All Departments (Optional)</option>
                    @foreach ($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
                <label class="flex items-center gap-2 text-sm text-slate-700 sm:col-span-2">
                    <input type="checkbox" name="is_pinned" value="1" class="rounded border-slate-300 text-indigo-700">
                    <span>Pin announcement</span>
                </label>
            </div>
            <textarea name="content" rows="3" placeholder="Write announcement details..." required class="block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm"></textarea>
            <button type="submit" class="rounded-xl bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Publish &amp; Send Notifications</button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse ($announcements as $ann)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            @if ($ann->is_pinned)
                                <span class="rounded bg-amber-100 px-2 py-0.5 text-[10px] font-bold uppercase text-amber-800">Pinned</span>
                            @endif
                            <span class="rounded bg-indigo-50 px-2 py-0.5 text-[10px] font-bold uppercase text-indigo-700">{{ $ann->target_role }}</span>
                            @if ($ann->course)
                                <span class="rounded bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">{{ $ann->course->code }}</span>
                            @endif
                        </div>
                        <h3 class="mt-2 text-base font-bold text-slate-900">{{ $ann->title }}</h3>
                        <p class="mt-1 text-sm text-slate-600 leading-relaxed">{{ $ann->content }}</p>
                        <p class="mt-2 text-xs text-slate-400">Posted by {{ $ann->author->name }} &bull; {{ $ann->published_at?->diffForHumans() }}</p>
                    </div>
                    <form action="{{ route('admin.announcements.destroy', $ann) }}" method="POST" onsubmit="return confirm('Delete announcement?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs font-medium text-rose-600 hover:underline">Delete</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500">No announcements published yet.</div>
        @endforelse
        {{ $announcements->links() }}
    </div>
@endsection
