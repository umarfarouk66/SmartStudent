@extends('layouts.portal')

@section('title', 'My Attendance — SmartStudent')
@section('page-title', 'Attendance Monitoring')

@section('content')
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($courseSummary as $item)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-xs font-bold text-indigo-700">{{ $item['course']->code }}</span>
                    <span class="text-sm font-extrabold {{ $item['percentage'] >= 75 ? 'text-emerald-700' : 'text-rose-700' }}">{{ $item['percentage'] }}%</span>
                </div>
                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $item['course']->title }}</p>
                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full {{ $item['percentage'] >= 75 ? 'bg-emerald-600' : 'bg-rose-600' }}" style="width: {{ $item['percentage'] }}%"></div>
                </div>
                <p class="mt-2 text-xs text-slate-500">Attended {{ $item['present'] }} of {{ $item['total'] }} classes ({{ $item['absent'] }} absent)</p>
            </div>
        @empty
            <div class="sm:col-span-3 rounded-2xl border border-slate-200 bg-white p-6 text-center text-sm text-slate-500">
                No attendance records have been logged for this semester yet.
            </div>
        @endforelse
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Course</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Recorded By</th>
                    <th class="px-4 py-3">Remarks</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($records as $rec)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $rec->attendance_date->format('M d, Y') }}</td>
                        <td class="px-4 py-3 font-mono text-xs font-bold text-indigo-800">{{ $rec->course->code }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $rec->status === 'present' ? 'bg-emerald-50 text-emerald-700' : ($rec->status === 'absent' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                                {{ ucfirst($rec->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $rec->lecturer->full_name }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $rec->remarks ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No attendance history found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
