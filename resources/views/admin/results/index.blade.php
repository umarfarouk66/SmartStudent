@extends('layouts.portal')

@section('title', 'Manage Results — SmartStudent')
@section('page-title', 'Results Management & Publication')

@section('content')
    <div class="mb-6 grid gap-6 lg:grid-cols-2">
        <!-- Enter / Override Score -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Enter / Update Student Score</h2>
            <form action="{{ route('admin.results.store') }}" method="POST" class="mt-4 grid gap-3 sm:grid-cols-2">
                @csrf
                <select name="student_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Select Student</option>
                    @foreach ($students as $st)
                        <option value="{{ $st->id }}">{{ $st->matric_number }} &mdash; {{ $st->user->name }}</option>
                    @endforeach
                </select>
                <select name="course_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Select Course</option>
                    @foreach ($courses as $c)
                        <option value="{{ $c->id }}">{{ $c->code }} &mdash; {{ $c->title }}</option>
                    @endforeach
                </select>
                <select name="semester_id" required class="sm:col-span-2 rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    @foreach ($semesters as $sem)
                        <option value="{{ $sem->id }}" @selected($selectedSemesterId == $sem->id)>{{ $sem->academicSession->name }} &bull; {{ $sem->name }}</option>
                    @endforeach
                </select>
                <input name="ca_score" type="number" step="0.01" min="0" max="30" placeholder="CA Score (0-30)" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <input name="exam_score" type="number" step="0.01" min="0" max="70" placeholder="Exam Score (0-70)" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <label class="sm:col-span-2 flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="publish_now" value="1" class="rounded border-slate-300 text-indigo-700">
                    <span>Publish immediately (notifies student)</span>
                </label>
                <button type="submit" class="sm:col-span-2 rounded-xl bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-800">Save Score</button>
            </form>
        </div>

        <!-- Bulk Publish -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Approve &amp; Publish Results</h2>
                <p class="mt-1 text-sm text-slate-500">Only published results are visible to students on their GPA/CGPA portal.</p>
                <form action="{{ route('admin.results.publish-bulk') }}" method="POST" class="mt-4 space-y-3" onsubmit="return confirm('Publish all matching unpublished results and notify students?');">
                    @csrf
                    <select name="semester_id" required class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($semesters as $sem)
                            <option value="{{ $sem->id }}" @selected($selectedSemesterId == $sem->id)>{{ $sem->academicSession->name }} &bull; {{ $sem->name }}</option>
                        @endforeach
                    </select>
                    <select name="course_id" class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="">All Courses in Semester</option>
                        @foreach ($courses as $c)
                            <option value="{{ $c->id }}">{{ $c->code }} &mdash; {{ $c->title }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">Publish Approved Results</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <form method="GET" action="{{ route('admin.results.index') }}" class="mb-4 flex flex-wrap gap-2">
        <select name="semester_id" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
            @foreach ($semesters as $sem)
                <option value="{{ $sem->id }}" @selected($selectedSemesterId == $sem->id)>{{ $sem->academicSession->name }} &bull; {{ $sem->name }}</option>
            @endforeach
        </select>
        <select name="course_id" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">All Courses</option>
            @foreach ($courses as $c)
                <option value="{{ $c->id }}" @selected($courseId == $c->id)>{{ $c->code }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            @foreach (['draft', 'submitted', 'published'] as $st)
                <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Filter</button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Course</th>
                        <th class="px-4 py-3">CA</th>
                        <th class="px-4 py-3">Exam</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Grade</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($results as $res)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-900">{{ $res->student->user->name }}</p>
                                <p class="font-mono text-xs text-slate-500">{{ $res->student->matric_number }}</p>
                            </td>
                            <td class="px-4 py-3 font-semibold">{{ $res->course->code }}</td>
                            <td class="px-4 py-3">{{ $res->ca_score }}</td>
                            <td class="px-4 py-3">{{ $res->exam_score }}</td>
                            <td class="px-4 py-3 font-bold">{{ $res->total_score }}</td>
                            <td class="px-4 py-3 font-bold text-indigo-700">{{ $res->grade }} ({{ $res->grade_point }})</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $res->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ ucfirst($res->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('admin.results.toggle-publish', $res) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1 text-xs font-semibold hover:bg-slate-50">
                                        {{ $res->status === 'published' ? 'Unpublish' : 'Publish' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">No result records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-4 py-3">{{ $results->links() }}</div>
    </div>
@endsection
