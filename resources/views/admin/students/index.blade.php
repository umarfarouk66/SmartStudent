@extends('layouts.portal')

@section('title', 'Manage Students — SmartStudent')
@section('page-title', 'Manage Students')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.students.index') }}" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search name, matric no, email..."
                class="w-64 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-indigo-600 focus:outline-none">
            <select name="department_id" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">All Departments</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}" @selected($departmentId == $dept->id)>{{ $dept->name }}</option>
                @endforeach
            </select>
            <select name="level_id" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">All Levels</option>
                @foreach ($levels as $lvl)
                    <option value="{{ $lvl->id }}" @selected($levelId == $lvl->id)>{{ $lvl->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Filter</button>
            @if ($search || $departmentId || $levelId)
                <a href="{{ route('admin.students.index') }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.students.create') }}" class="rounded-xl bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-800">
            + Add New Student
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Matric Number</th>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Department &amp; Programme</th>
                        <th class="px-4 py-3">Level</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $student)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-indigo-800">{{ $student->matric_number }}</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900">{{ $student->user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $student->user->email }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-slate-800">{{ $student->department->name }}</p>
                                <p class="text-xs text-slate-500">{{ $student->programme->name }}</p>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $student->level->name }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $student->user->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $student->user->is_active ? ucfirst($student->status) : 'Deactivated' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('admin.students.show', $student) }}" class="inline-block rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100">Profile</a>
                                <a href="{{ route('admin.students.edit', $student) }}" class="inline-block rounded-lg border border-indigo-200 bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-100">Edit</a>
                                <form action="{{ route('admin.students.toggle', $student) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-800 hover:bg-amber-100">
                                        {{ $student->user->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.students.destroy', $student) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this student account?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-100">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No student records matched your search.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-4 py-3">
            {{ $students->links() }}
        </div>
    </div>
@endsection
