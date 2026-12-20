@extends('layouts.portal')

@section('title', 'Academic Sessions — SmartStudent')
@section('page-title', 'Academic Sessions & Semesters')

@section('content')
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900">Create Academic Session</h2>
        <form action="{{ route('admin.sessions.store') }}" method="POST" class="mt-4 grid gap-3 sm:grid-cols-4">
            @csrf
            <input name="name" type="text" placeholder="e.g. 2026/2027" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input name="start_date" type="date" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input name="end_date" type="date" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="rounded-xl bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-800">+ Create Session</button>
        </form>
    </div>

    <div class="space-y-5">
        @foreach ($sessions as $session)
            <div class="rounded-2xl border {{ $session->is_current ? 'border-indigo-300 bg-white ring-1 ring-indigo-200' : 'border-slate-200 bg-white' }} p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $session->name }} Academic Session</h3>
                        <p class="text-xs text-slate-500">
                            {{ $session->start_date?->format('M d, Y') ?? 'TBD' }} &ndash; {{ $session->end_date?->format('M d, Y') ?? 'TBD' }}
                        </p>
                    </div>
                    @if ($session->is_current)
                        <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-800">Current Session</span>
                    @endif
                </div>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    @foreach ($session->semesters as $sem)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-900">{{ $sem->name }}</span>
                                <div class="flex gap-1.5">
                                    @if ($sem->is_current)
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-800">Active Semester</span>
                                    @endif
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $sem->registration_open ? 'bg-sky-100 text-sky-800' : 'bg-slate-200 text-slate-600' }}">
                                        Reg: {{ $sem->registration_open ? 'Open' : 'Closed' }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                @if (! $sem->is_current)
                                    <form action="{{ route('admin.semesters.set-current', $sem) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="rounded-lg bg-indigo-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-800">Set as Active</button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.semesters.toggle-registration', $sem) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    <input type="date" name="registration_deadline" value="{{ $sem->registration_deadline?->toDateString() }}" class="rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs">
                                    <button type="submit" class="rounded-lg border {{ $sem->registration_open ? 'border-rose-300 bg-rose-50 text-rose-700' : 'border-emerald-300 bg-emerald-50 text-emerald-700' }} px-3 py-1.5 text-xs font-semibold">
                                        {{ $sem->registration_open ? 'Close Registration' : 'Open Registration' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endsection
