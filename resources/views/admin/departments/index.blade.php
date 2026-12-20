@extends('layouts.portal')

@section('title', 'Academic Structure — SmartStudent')
@section('page-title', 'Faculties, Departments, Programmes & Levels')

@section('content')
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Faculties -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Faculties</h2>
            <form action="{{ route('admin.faculties.store') }}" method="POST" class="mt-4 grid gap-2 sm:grid-cols-3">
                @csrf
                <input name="name" type="text" placeholder="Faculty Name" required class="sm:col-span-2 rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <div class="flex gap-2">
                    <input name="code" type="text" placeholder="Code" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <button type="submit" class="rounded-xl bg-indigo-700 px-3.5 py-2 text-sm font-semibold text-white">Add</button>
                </div>
            </form>
            <ul class="mt-4 divide-y divide-slate-100 text-sm">
                @foreach ($faculties as $fac)
                    <li class="flex items-center justify-between py-2.5">
                        <div>
                            <span class="font-semibold text-slate-900">{{ $fac->name }}</span>
                            <span class="ml-2 rounded bg-slate-100 px-2 py-0.5 text-xs font-mono">{{ $fac->code }}</span>
                        </div>
                        <form action="{{ route('admin.faculties.destroy', $fac) }}" method="POST" onsubmit="return confirm('Delete faculty and its departments?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-medium text-rose-600 hover:underline">Delete</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Academic Levels -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Academic Levels</h2>
            <form action="{{ route('admin.levels.store') }}" method="POST" class="mt-4 grid gap-2 sm:grid-cols-4">
                @csrf
                <input name="name" type="text" placeholder="500 Level" required class="sm:col-span-2 rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <input name="code" type="text" placeholder="500" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <div class="flex gap-2">
                    <input name="sort_order" type="number" min="1" value="5" required class="w-16 rounded-xl border border-slate-300 px-2 py-2 text-sm">
                    <button type="submit" class="rounded-xl bg-indigo-700 px-3.5 py-2 text-sm font-semibold text-white">Add</button>
                </div>
            </form>
            <ul class="mt-4 divide-y divide-slate-100 text-sm">
                @foreach ($levels as $lvl)
                    <li class="flex items-center justify-between py-2.5">
                        <div>
                            <span class="font-semibold text-slate-900">{{ $lvl->name }}</span>
                            <span class="ml-2 text-xs text-slate-500">({{ $lvl->students_count }} students, {{ $lvl->courses_count }} courses)</span>
                        </div>
                        <form action="{{ route('admin.levels.destroy', $lvl) }}" method="POST" onsubmit="return confirm('Delete level?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-medium text-rose-600 hover:underline">Delete</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Departments -->
    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900">Departments</h2>
        <form action="{{ route('admin.departments.store') }}" method="POST" class="mt-4 grid gap-3 sm:grid-cols-4">
            @csrf
            <select name="faculty_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Select Faculty</option>
                @foreach ($faculties as $fac)
                    <option value="{{ $fac->id }}">{{ $fac->name }}</option>
                @endforeach
            </select>
            <input name="name" type="text" placeholder="Department Name" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input name="code" type="text" placeholder="Code (e.g. CYB)" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="rounded-xl bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-800">+ Add Department</button>
        </form>

        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="py-2.5 pr-4">Code</th>
                        <th class="py-2.5 pr-4">Department</th>
                        <th class="py-2.5 pr-4">Faculty</th>
                        <th class="py-2.5 pr-4">Students</th>
                        <th class="py-2.5 pr-4">Courses</th>
                        <th class="py-2.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($departments as $dept)
                        <tr>
                            <td class="py-3 pr-4 font-mono text-xs font-bold text-indigo-800">{{ $dept->code }}</td>
                            <td class="py-3 pr-4 font-medium text-slate-900">{{ $dept->name }}</td>
                            <td class="py-3 pr-4 text-slate-600">{{ $dept->faculty->name }}</td>
                            <td class="py-3 pr-4">{{ $dept->students_count }}</td>
                            <td class="py-3 pr-4">{{ $dept->courses_count }}</td>
                            <td class="py-3 text-right">
                                <form action="{{ route('admin.departments.destroy', $dept) }}" method="POST" onsubmit="return confirm('Delete department?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-rose-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Academic Programmes -->
    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900">Academic Programmes</h2>
        <form action="{{ route('admin.programmes.store') }}" method="POST" class="mt-4 grid gap-3 sm:grid-cols-5">
            @csrf
            <select name="department_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Select Department</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                @endforeach
            </select>
            <input name="name" type="text" placeholder="Programme Name" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input name="code" type="text" placeholder="Code (BSC-CYB)" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <div class="flex gap-2">
                <input name="degree_type" type="text" value="B.Sc." required class="w-1/2 rounded-xl border border-slate-300 px-2.5 py-2 text-sm">
                <input name="duration_years" type="number" min="1" max="7" value="4" required class="w-1/2 rounded-xl border border-slate-300 px-2.5 py-2 text-sm">
            </div>
            <button type="submit" class="rounded-xl bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-800">+ Add Programme</button>
        </form>

        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="py-2 pr-4">Code</th>
                        <th class="py-2 pr-4">Programme</th>
                        <th class="py-2 pr-4">Department</th>
                        <th class="py-2 pr-4">Duration</th>
                        <th class="py-2 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($programmes as $prog)
                        <tr>
                            <td class="py-2.5 pr-4 font-mono text-xs font-bold">{{ $prog->code }}</td>
                            <td class="py-2.5 pr-4 font-medium">{{ $prog->name }}</td>
                            <td class="py-2.5 pr-4 text-slate-600">{{ $prog->department->name }}</td>
                            <td class="py-2.5 pr-4">{{ $prog->duration_years }} Years ({{ $prog->degree_type }})</td>
                            <td class="py-2.5 text-right">
                                <form action="{{ route('admin.programmes.destroy', $prog) }}" method="POST" onsubmit="return confirm('Delete programme?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-rose-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
