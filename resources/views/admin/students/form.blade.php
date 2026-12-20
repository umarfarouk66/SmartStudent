@extends('layouts.portal')

@section('title', ($student ? 'Edit Student' : 'Add Student').' — SmartStudent')
@section('page-title', $student ? 'Edit Student Record' : 'Register New Student')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
        <form action="{{ $student ? route('admin.students.update', $student) : route('admin.students.store') }}" method="POST" class="space-y-5">
            @csrf
            @if ($student) @method('PUT') @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Full Name *</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $student?->user->name) }}" required
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="matric_number" class="block text-sm font-medium text-slate-700">Matriculation Number *</label>
                    <input id="matric_number" name="matric_number" type="text" value="{{ old('matric_number', $student?->matric_number) }}" required placeholder="SSU/2025/CSC/010"
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email Address *</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $student?->user->email) }}" required
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700">Phone Number</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $student?->user->phone) }}"
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="department_id" class="block text-sm font-medium text-slate-700">Department *</label>
                    <select id="department_id" name="department_id" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        <option value="">Select Department</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}" @selected(old('department_id', $student?->department_id) == $dept->id)>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="programme_id" class="block text-sm font-medium text-slate-700">Academic Programme *</label>
                    <select id="programme_id" name="programme_id" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        <option value="">Select Programme</option>
                        @foreach ($programmes as $prog)
                            <option value="{{ $prog->id }}" @selected(old('programme_id', $student?->programme_id) == $prog->id)>{{ $prog->name }} ({{ $prog->department->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="level_id" class="block text-sm font-medium text-slate-700">Academic Level *</label>
                    <select id="level_id" name="level_id" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        @foreach ($levels as $lvl)
                            <option value="{{ $lvl->id }}" @selected(old('level_id', $student?->level_id) == $lvl->id)>{{ $lvl->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="admission_session_id" class="block text-sm font-medium text-slate-700">Admission Session</label>
                    <select id="admission_session_id" name="admission_session_id" class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        <option value="">Select Session</option>
                        @foreach ($sessions as $sess)
                            <option value="{{ $sess->id }}" @selected(old('admission_session_id', $student?->admission_session_id) == $sess->id)>{{ $sess->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="gender" class="block text-sm font-medium text-slate-700">Gender</label>
                    <select id="gender" name="gender" class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        <option value="">Select</option>
                        <option value="Male" @selected(old('gender', $student?->gender) === 'Male')>Male</option>
                        <option value="Female" @selected(old('gender', $student?->gender) === 'Female')>Female</option>
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700">Account Status *</label>
                    <select id="status" name="status" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        @foreach (['active', 'inactive', 'suspended', 'graduated'] as $st)
                            <option value="{{ $st }}" @selected(old('status', $student?->status ?? 'active') === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label for="address" class="block text-sm font-medium text-slate-700">Address</label>
                    <input id="address" name="address" type="text" value="{{ old('address', $student?->address) }}"
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label for="password" class="block text-sm font-medium text-slate-700">
                        Password {{ $student ? '(leave blank to keep existing)' : '*' }}
                    </label>
                    <input id="password" name="password" type="password" {{ $student ? '' : 'required' }}
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.students.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="rounded-xl bg-indigo-700 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-800">
                    {{ $student ? 'Update Student' : 'Create Student' }}
                </button>
            </div>
        </form>
    </div>
@endsection
