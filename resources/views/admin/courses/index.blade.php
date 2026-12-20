@extends('layouts.portal')

@section('title', 'Manage Courses — SmartStudent')
@section('page-title', 'Course Catalog & Lecturer Allocation')

@section('content')
    <div class="mb-6 grid gap-6 lg:grid-cols-2">
        <!-- Create Course -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Create New Course</h2>
            <form action="{{ route('admin.courses.store') }}" method="POST" class="mt-4 grid gap-3 sm:grid-cols-2">
                @csrf
                <input name="code" type="text" placeholder="Course Code (e.g. CSC 305)" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <input name="title" type="text" placeholder="Course Title" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <select name="department_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Department</option>
                    @foreach ($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
                <select name="level_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Level</option>
                    @foreach ($levels as $lvl)
                        <option value="{{ $lvl->id }}">{{ $lvl->name }}</option>
                    @endforeach
                </select>
                <select name="semester_number" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="1">First Semester</option>
                    <option value="2">Second Semester</option>
                </select>
                <input name="credit_units" type="number" min="1" max="10" value="3" placeholder="Units" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <label class="flex items-center gap-2 text-sm text-slate-700 sm:col-span-2">
                    <input type="checkbox" name="is_elective" value="1" class="rounded border-slate-300 text-indigo-700">
                    <span>Mark as Elective Course</span>
                </label>
                <button type="submit" class="sm:col-span-2 rounded-xl bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">+ Add Course</button>
            </form>
        </div>

        <!-- Assign Lecturer -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Assign Course to Lecturer</h2>
            <form action="{{ route('admin.courses.assign-lecturer') }}" method="POST" class="mt-4 space-y-3">
                @csrf
                <select name="course_id" required class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Select Course</option>
                    @foreach ($courses as $c)
                        <option value="{{ $c->id }}">{{ $c->code }} &mdash; {{ $c->title }}</option>
                    @endforeach
                </select>
                <select name="lecturer_id" required class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Select Lecturer</option>
                    @foreach ($lecturers as $lect)
                        <option value="{{ $lect->id }}">{{ $lect->full_name }} ({{ $lect->staff_id }})</option>
                    @endforeach
                </select>
                <select name="semester_id" required class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    @foreach ($semesters as $sem)
                        <option value="{{ $sem->id }}" @selected($currentSemester && $currentSemester->id === $sem->id)>
                            {{ $sem->academicSession->name }} &bull; {{ $sem->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="w-full rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">Assign Lecturer</button>
            </form>
        </div>
    </div>

    <!-- Filter & Courses Table -->
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.courses.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search code or title..." class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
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
            <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Code</th>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Dept / Level</th>
                        <th class="px-4 py-3">Units / Sem</th>
                        <th class="px-4 py-3">Assigned Lecturers</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($courses as $course)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs font-bold text-indigo-800">{{ $course->code }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">
                                {{ $course->title }}
                                @if ($course->is_elective)
                                    <span class="ml-1 rounded bg-sky-50 px-1.5 py-0.5 text-[10px] font-bold text-sky-700">Elective</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $course->department->code }} &bull; {{ $course->level->name }}</td>
                            <td class="px-4 py-3">{{ $course->credit_units }}U &bull; Sem {{ $course->semester_number }}</td>
                            <td class="px-4 py-3 text-xs">
                                @forelse ($course->courseAssignments as $ca)
                                    <div class="flex items-center gap-1.5">
                                        <span>{{ $ca->lecturer->full_name }}</span>
                                        <form action="{{ route('admin.courses.unassign-lecturer', $ca) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" title="Remove lecturer" class="text-rose-600 hover:underline">&times;</button>
                                        </form>
                                    </div>
                                @empty
                                    <span class="text-slate-400">Unassigned</span>
                                @endforelse
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $course->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap">
                                <form action="{{ route('admin.courses.toggle', $course) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-800">
                                        {{ $course->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="inline" onsubmit="return confirm('Delete this course?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-4 py-3">{{ $courses->links() }}</div>
    </div>
@endsection
