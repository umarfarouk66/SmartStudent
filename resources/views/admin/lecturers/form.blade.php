@extends('layouts.portal')

@section('title', ($lecturer ? 'Edit Lecturer' : 'Add Lecturer').' — SmartStudent')
@section('page-title', $lecturer ? 'Edit Lecturer' : 'Register New Lecturer')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
        <form action="{{ $lecturer ? route('admin.lecturers.update', $lecturer) : route('admin.lecturers.store') }}" method="POST" class="space-y-5">
            @csrf
            @if ($lecturer) @method('PUT') @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700">Academic Title</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $lecturer?->title) }}" placeholder="Dr., Prof., Mr., Ms."
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Full Name *</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $lecturer?->user->name) }}" required
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="staff_id" class="block text-sm font-medium text-slate-700">Staff ID *</label>
                    <input id="staff_id" name="staff_id" type="text" value="{{ old('staff_id', $lecturer?->staff_id) }}" required placeholder="SSU/STF/CSC/030"
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="department_id" class="block text-sm font-medium text-slate-700">Department *</label>
                    <select id="department_id" name="department_id" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}" @selected(old('department_id', $lecturer?->department_id) == $dept->id)>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email *</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $lecturer?->user->email) }}" required
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700">Phone</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $lecturer?->user->phone) }}"
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="specialization" class="block text-sm font-medium text-slate-700">Specialization</label>
                    <input id="specialization" name="specialization" type="text" value="{{ old('specialization', $lecturer?->specialization) }}"
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="office_location" class="block text-sm font-medium text-slate-700">Office Location</label>
                    <input id="office_location" name="office_location" type="text" value="{{ old('office_location', $lecturer?->office_location) }}"
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700">Status *</label>
                    <select id="status" name="status" class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        <option value="active" @selected(old('status', $lecturer?->status ?? 'active') === 'active')>Active</option>
                        <option value="inactive" @selected(old('status', $lecturer?->status) === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password {{ $lecturer ? '(optional)' : '*' }}</label>
                    <input id="password" name="password" type="password" {{ $lecturer ? '' : 'required' }}
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.lecturers.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Cancel</a>
                <button type="submit" class="rounded-xl bg-indigo-700 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-800">
                    {{ $lecturer ? 'Update Lecturer' : 'Create Lecturer' }}
                </button>
            </div>
        </form>
    </div>
@endsection
