@extends('layouts.portal')

@section('title', 'Notifications — SmartStudent')
@section('page-title', 'Academic Notifications')

@section('content')
    <div class="mb-4 flex justify-end">
        <form action="{{ route('student.notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                Mark All as Read
            </button>
        </form>
    </div>

    <div class="space-y-3">
        @forelse ($notifications as $notif)
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border {{ $notif->isRead() ? 'border-slate-200 bg-white' : 'border-indigo-300 bg-indigo-50/40' }} p-5 shadow-xs">
                <div>
                    <div class="flex items-center gap-2">
                        @if (! $notif->isRead())
                            <span class="h-2 w-2 rounded-full bg-indigo-600"></span>
                        @endif
                        <span class="rounded bg-slate-100 px-2 py-0.5 text-[10px] font-bold uppercase text-slate-700">{{ $notif->type }}</span>
                        <span class="text-xs text-slate-400">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                    <h2 class="mt-1.5 text-sm font-bold text-slate-900">{{ $notif->title }}</h2>
                    <p class="mt-0.5 text-sm text-slate-600">{{ $notif->message }}</p>
                </div>

                <form action="{{ route('student.notifications.read', $notif) }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-indigo-700 hover:bg-indigo-50">
                        {{ $notif->action_url ? 'Open' : ($notif->isRead() ? 'Read' : 'Mark as Read') }}
                    </button>
                </form>
            </div>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500">You have no notifications yet.</div>
        @endforelse
        {{ $notifications->links() }}
    </div>
@endsection
