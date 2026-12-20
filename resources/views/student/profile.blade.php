@extends('layouts.portal')

@section('title', 'My Profile — SmartStudent')
@section('page-title', 'Student Academic Profile')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
            <div class="flex items-center gap-3">
                @if ($student->user->avatar)
                    <img src="{{ asset('storage/'.$student->user->avatar) }}" alt="{{ $student->user->name }}" class="h-14 w-14 rounded-2xl object-cover">
                @else
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-700 text-xl font-bold text-white">
                        {{ strtoupper(substr($student->user->name, 0, 1)) }}
                    </span>
                @endif
                <div>
                    <h2 class="text-lg font-bold text-slate-900">{{ $student->user->name }}</h2>
                    <p class="font-mono text-xs font-semibold text-indigo-700">{{ $student->matric_number }}</p>
                </div>
            </div>

            <dl class="border-t border-slate-100 pt-4 space-y-2.5 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Faculty</dt><dd class="font-medium text-right">{{ $student->department->faculty->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Department</dt><dd class="font-medium">{{ $student->department->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Programme</dt><dd class="font-medium">{{ $student->programme->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Level</dt><dd class="font-medium">{{ $student->level->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Email</dt><dd class="font-medium">{{ $student->user->email }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Admission</dt><dd class="font-medium">{{ $student->admissionSession?->name ?? 'N/A' }}</dd></div>
            </dl>
            <p class="text-xs text-slate-400">Academic details are controlled by the administration. Contact admin for corrections.</p>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h2 class="text-base font-bold text-slate-900">Update Permitted Personal Information</h2>
                <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-4 grid gap-4 sm:grid-cols-2">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Phone Number</label>
                        <input name="phone" type="text" value="{{ old('phone', $student->user->phone) }}" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Residential Address</label>
                        <input name="address" type="text" value="{{ old('address', $student->address) }}" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Guardian / Next of Kin Name</label>
                        <input name="guardian_name" type="text" value="{{ old('guardian_name', $student->guardian_name) }}" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Guardian Phone</label>
                        <input name="guardian_phone" type="text" value="{{ old('guardian_phone', $student->guardian_phone) }}" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-700">Profile Picture (JPG/PNG/WEBP, max 2MB)</label>
                        <input name="avatar" type="file" accept="image/*" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="rounded-xl bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Save Changes</button>
                    </div>
                </form>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h2 class="text-base font-bold text-slate-900">Change Account Password</h2>
                <form action="{{ route('student.profile.password') }}" method="POST" class="mt-4 grid gap-4 sm:grid-cols-3">
                    @csrf @method('PUT')
                    <input name="current_password" type="password" placeholder="Current Password" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <input name="password" type="password" placeholder="New Password (8+ chars)" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <input name="password_confirmation" type="password" placeholder="Confirm Password" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <div class="sm:col-span-3">
                        <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-800">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
