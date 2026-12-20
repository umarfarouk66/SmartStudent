@extends('layouts.portal')

@section('title', 'Manage Lecturers — SmartStudent')
@section('page-title', 'Manage Lecturers')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.lecturers.index') }}" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search name, staff ID, email..."
                class="w-64 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
            <select name="department_id" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">All Departments</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}" @selected($departmentId == $dept->id)>{{ $dept->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>

        <a href="{{ route('admin.lecturers.create') }}" class="rounded-xl bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">
            + Add New Lecturer
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Staff ID</th>
                        <th class="px-4 py-3">Lecturer</th>
                        <th class="px-4 py-3">Department</th>
                        <th class="px-4 py-3">Courses Assigned</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($lecturers as $lect)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-indigo-800">{{ $lect->staff_id }}</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900">{{ $lect->full_name }}</p>
                                <p class="text-xs text-slate-500">{{ $lect->user->email }}</p>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $lect->department->name }}</td>
                            <td class="px-4 py-3">{{ $lect->course_assignments_count }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $lect->user->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $lect->user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('admin.lecturers.edit', $lect) }}" class="inline-block rounded-lg border border-indigo-200 bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">Edit</a>
                                <form action="{{ route('admin.lecturers.toggle', $lect) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-800">
                                        {{ $lect->user->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.lecturers.destroy', $lect) }}" method="POST" class="inline" onsubmit="return confirm('Delete this lecturer account?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No lecturers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-4 py-3">{{ $lecturers->links() }}</div>
    </div>
@endsection
