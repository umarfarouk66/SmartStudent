@extends('layouts.portal')

@section('title', 'Course Registration — SmartStudent')
@section('page-title', 'Online Course Registration')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
        <div>
            <p class="text-sm font-bold text-slate-900">
                {{ $currentSemester ? $currentSemester->academicSession->name.' — '.$currentSemester->name : 'No Active Semester' }}
            </p>
            <p class="mt-0.5 text-xs text-slate-500">
                Allowed Credit Load: <strong>{{ $minUnits }} &ndash; {{ $maxUnits }} Units</strong> &bull;
                Currently Registered: <strong class="text-indigo-700">{{ $totalUnits }} Units</strong>
            </p>
        </div>

        <div class="flex items-center gap-3">
            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $currentSemester && $currentSemester->isRegistrationOpen() ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                {{ $currentSemester && $currentSemester->isRegistrationOpen() ? 'Registration Open' : 'Registration Closed' }}
            </span>
            @if ($registered->isNotEmpty())
                <a href="{{ route('student.registration.slip') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                    Print / View Registration Slip
                </a>
            @endif
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Registered Courses -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-3">Registered Courses ({{ $registered->count() }})</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="py-2 pr-3">Code</th>
                            <th class="py-2 pr-3">Title</th>
                            <th class="py-2 pr-3">Units</th>
                            <th class="py-2 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($registered as $reg)
                            <tr>
                                <td class="py-2.5 pr-3 font-mono text-xs font-bold text-indigo-800">{{ $reg->course->code }}</td>
                                <td class="py-2.5 pr-3 font-medium">{{ $reg->course->title }}</td>
                                <td class="py-2.5 pr-3">{{ $reg->course->credit_units }}</td>
                                <td class="py-2.5 text-right">
                                    @if ($currentSemester && $currentSemester->isRegistrationOpen())
                                        <form action="{{ route('student.registration.drop', $reg) }}" method="POST" onsubmit="return confirm('Drop {{ $reg->course->code }} from your registration?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Drop</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">Locked</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-6 text-center text-slate-500">No courses registered yet for this semester.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Available Eligible Courses -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-base font-bold text-slate-900">Available Eligible Courses</h2>
                <span class="text-xs font-semibold text-indigo-700">Selected Total: <span id="projected-units">{{ $totalUnits }}</span> / {{ $maxUnits }} Units</span>
            </div>

            @if ($currentSemester && $currentSemester->isRegistrationOpen())
                <form action="{{ route('student.registration.store') }}" method="POST">
                    @csrf
                    <div class="space-y-2.5 max-h-96 overflow-y-auto pr-1">
                        @forelse ($eligibleCourses as $course)
                            <label class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-3 hover:border-indigo-400 cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" name="course_ids[]" value="{{ $course->id }}" data-units="{{ $course->credit_units }}"
                                        class="course-check h-4 w-4 rounded border-slate-300 text-indigo-700">
                                    <div>
                                        <p class="text-sm font-bold text-slate-900">{{ $course->code }} &mdash; {{ $course->title }}</p>
                                        <p class="text-xs text-slate-500">{{ $course->level->name }} &bull; {{ $course->is_elective ? 'Elective' : 'Core' }}</p>
                                    </div>
                                </div>
                                <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">{{ $course->credit_units }}U</span>
                            </label>
                        @empty
                            <p class="py-6 text-center text-sm text-slate-500">All eligible courses for this semester are already registered.</p>
                        @endforelse
                    </div>

                    @if ($eligibleCourses->isNotEmpty())
                        <button type="submit" class="mt-4 w-full rounded-xl bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">
                            Register Selected Courses
                        </button>
                    @endif
                </form>
            @else
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    Online course registration is currently closed. Please contact the administration if you require assistance.
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        const baseUnits = {{ (int) $totalUnits }};
        const out = document.getElementById('projected-units');
        document.querySelectorAll('.course-check').forEach(cb => {
            cb.addEventListener('change', () => {
                let added = 0;
                document.querySelectorAll('.course-check:checked').forEach(c => {
                    added += parseInt(c.dataset.units || '0', 10);
                });
                if (out) out.textContent = String(baseUnits + added);
            });
        });
    </script>
    @endpush
@endsection
