@extends('layouts.public')

@section('title', 'Reset Password — SmartStudent')

@section('content')
    <div class="mx-auto max-w-md px-4 py-14 sm:px-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-7 sm:p-8 shadow-sm">
            <h1 class="text-2xl font-bold text-slate-900">Reset Your Password</h1>
            <p class="mt-1 text-sm text-slate-500">Choose a strong new password (minimum 8 characters).</p>

            <div class="mt-6">
                @include('partials.alerts')

                <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email Address</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">New Password</label>
                        <input id="password" name="password" type="password" required
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirm New Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-indigo-700 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-800 transition">
                        Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
