@extends('layouts.portal')

@section('title', 'Student Profile — SmartStudent')
@section('page-title', 'Student Academic Profile')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.students.index') }}" class="text-sm font-medium text-indigo-700 hover:underline">&larr; Back to Students</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-3">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-700 text-lg font-bold text-white">
                    {{ strtoupper(substr($student->user->name, 0, 1)) }}
                </span>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">{{ $student->user->name }}</h2>
                    <p class="font-mono text-xs font-semibold text-indigo-700">{{ $student->matric_number }}</p>
                </div>
            </div>
            <dl class="pt-3 border-t border-slate-100 space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Faculty</dt><dd class="font-medium text-right">{{ $student->department->faculty->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Department</dt><dd class="font-medium">{{ $student->department->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Programme</dt><dd class="font-medium">{{ $student->programme->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Level</dt><dd class="font-medium">{{ $student->level->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Email</dt><dd class="font-medium">{{ $student->user->email }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Phone</dt><dd class="font-medium">{{ $student->user->phone ?? 'N/A' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Cumulative GPA</dt><dd class="font-bold text-indigo-700">{{ number_format($cgpa, 2) }} / 5.00</dd></div>
            </dl>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h3 class="text-base font-bold text-slate-900 mb-3">Registered Courses</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="py-2 pr-4">Code</th>
                                <th class="py-2 pr-4">Title</th>
                                <th class="py-2 pr-4">Units</th>
                                <th class="py-2">Term</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($student->courseRegistrations as $reg)
                                <tr>
                                    <td class="py-2.5 pr-4 font-semibold">{{ $reg->course->code }}</td>
                                    <td class="py-2.5 pr-4">{{ $reg->course->title }}</td>
                                    <td class="py-2.5 pr-4">{{ $reg->course->credit_units }}</td>
                                    <td class="py-2.5 text-xs text-slate-500">{{ $reg->semester->academicSession->name }} ({{ $reg->semester->name }})</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-4 text-center text-slate-500">No course registrations found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h3 class="text-base font-bold text-slate-900 mb-3">Academic Results</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="py-2 pr-4">Course</th>
                                <th class="py-2 pr-4">CA</th>
                                <th class="py-2 pr-4">Exam</th>
                                <th class="py-2 pr-4">Total</th>
                                <th class="py-2 pr-4">Grade</th>
                                <th class="py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($student->results as $res)
                                <tr>
                                    <td class="py-2.5 pr-4 font-medium">{{ $res->course->code }}</td>
                                    <td class="py-2.5 pr-4">{{ $res->ca_score }}</td>
                                    <td class="py-2.5 pr-4">{{ $res->exam_score }}</td>
                                    <td class="py-2.5 pr-4 font-bold">{{ $res->total_score }}</td>
                                    <td class="py-2.5 pr-4 font-bold text-indigo-700">{{ $res->grade }}</td>
                                    <td class="py-2.5 text-xs uppercase">{{ $res->status }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-4 text-center text-slate-500">No results recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
