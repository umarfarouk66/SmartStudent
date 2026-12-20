@extends('layouts.portal')

@section('title', 'My Courses — SmartStudent')
@section('page-title', 'My Registered Courses & Materials')

@section('content')
    <div class="space-y-5">
        @forelse ($registrations as $reg)
            @php
                $course = $reg->course;
                $lects = $lecturersByCourse->get($course->id, collect());
                $mats = $materialsByCourse->get($course->id, collect());
            @endphp
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <span class="font-mono text-xs font-bold text-indigo-700">{{ $course->code }} &bull; {{ $course->credit_units }} Credit Units</span>
                        <h2 class="mt-1 text-lg font-bold text-slate-900">{{ $course->title }}</h2>
                        <p class="text-xs text-slate-500">
                            Lecturer(s):
                            @if ($lects->isNotEmpty())
                                {{ $lects->map(fn($l) => $l->lecturer->full_name)->implode(', ') }}
                            @else
                                To be announced
                            @endif
                        </p>
                    </div>
                </div>

                <div class="mt-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Course Materials</h3>
                    @if ($mats->isNotEmpty())
                        <div class="grid gap-2 sm:grid-cols-2">
                            @foreach ($mats as $mat)
                                <a href="{{ route('files.material', $mat) }}" class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm hover:border-indigo-400">
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $mat->title }}</p>
                                        <p class="text-xs text-slate-500">{{ $mat->file_name }} ({{ $mat->formattedSize() }})</p>
                                    </div>
                                    <span class="text-xs font-bold text-indigo-700">Download</span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-400">No lecture materials uploaded yet.</p>
                    @endif
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500">
                You have no registered courses for the current semester. <a href="{{ route('student.registration') }}" class="text-indigo-700 font-semibold underline">Register Courses</a>
            </div>
        @endforelse
    </div>
@endsection
