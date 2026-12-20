@extends('layouts.public')

@section('title', 'Forgot Password — SmartStudent')

@section('content')
    <div class="mx-auto max-w-md px-4 py-14 sm:px-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-7 sm:p-8 shadow-sm">
            <h1 class="text-2xl font-bold text-slate-900">Forgot Password</h1>
            <p class="mt-1 text-sm text-slate-500">Enter your registered email address to generate a password reset link.</p>

            <div class="mt-6">
                @include('partials.alerts')

                @if (session('demo_reset_url'))
                    <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs text-amber-900">
                        <p class="font-semibold">Local Development Reset Link:</p>
                        <a href="{{ session('demo_reset_url') }}" class="mt-1 block break-all font-medium text-indigo-700 underline">{{ session('demo_reset_url') }}</a>
                    </div>
                @endif

                <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email Address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-indigo-700 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-800 transition">
                        Send Reset Link
                    </button>
                </form>

                <div class="mt-4 text-center">
                    <a href="{{ route('login') }}" class="text-sm font-medium text-indigo-700 hover:underline">Back to Login</a>
                </div>
            </div>
        </div>
    </div>
@endsection
