@extends('layouts.portal')

@section('title', 'Lecturer Profile — SmartStudent')
@section('page-title', 'My Profile & Account Security')

@section('content')
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Academic &amp; Contact Information</h2>
            <dl class="mt-4 space-y-2 text-sm border-b border-slate-100 pb-4">
                <div class="flex justify-between"><dt class="text-slate-500">Name</dt><dd class="font-semibold">{{ $lecturer->full_name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Staff ID</dt><dd class="font-mono font-semibold">{{ $lecturer->staff_id }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Department</dt><dd class="font-medium">{{ $lecturer->department->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Email</dt><dd class="font-medium">{{ $lecturer->user->email }}</dd></div>
            </dl>

            <form action="{{ route('lecturer.profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700">Phone</label>
                    <input name="phone" type="text" value="{{ old('phone', $lecturer->user->phone) }}" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Specialization</label>
                    <input name="specialization" type="text" value="{{ old('specialization', $lecturer->specialization) }}" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Office Location</label>
                    <input name="office_location" type="text" value="{{ old('office_location', $lecturer->office_location) }}" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Profile Picture</label>
                    <input name="avatar" type="file" accept="image/*" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-1.5 text-sm">
                </div>
                <button type="submit" class="rounded-xl bg-indigo-700 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-800">Update Profile</button>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs h-fit">
            <h2 class="text-base font-bold text-slate-900">Change Password</h2>
            <form action="{{ route('lecturer.profile.password') }}" method="POST" class="mt-4 space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700">Current Password</label>
                    <input name="current_password" type="password" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">New Password</label>
                    <input name="password" type="password" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Confirm New Password</label>
                    <input name="password_confirmation" type="password" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-800">Update Password</button>
            </form>
        </div>
    </div>
@endsection
