@extends('layouts.public')

@section('title', 'Portal Login — SmartStudent')

@section('content')
    <div class="mx-auto max-w-md px-4 py-14 sm:px-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-7 sm:p-8 shadow-sm">
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-700 text-lg font-bold text-white shadow-sm">S</div>
                <h1 class="mt-4 text-2xl font-bold text-slate-900">Sign in to SmartStudent</h1>
                <p class="mt-1 text-sm text-slate-500">Enter your institutional email and password</p>
            </div>

            <div class="mt-6">
                @include('partials.alerts')

                <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email Address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                            placeholder="you@smartstudent.edu"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                            <a href="{{ route('password.request') }}" class="text-xs font-medium text-indigo-700 hover:underline">Forgot password?</a>
                        </div>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                            placeholder="••••••••"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>

                    <div class="flex items-center gap-2">
                        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-indigo-700 focus:ring-indigo-500">
                        <label for="remember" class="text-sm text-slate-600">Keep me signed in</label>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-indigo-700 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                        Sign In
                    </button>
                </form>

                <div class="mt-4 text-center text-sm text-slate-600">
                    New student?
                    <a href="{{ route('register') }}" class="font-semibold text-indigo-700 hover:underline">Register a Student Account</a>
                </div>
            </div>

            <!-- Demo Credentials Helper for Academic Evaluation -->
            <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs text-slate-600">
                <p class="font-semibold text-slate-800 mb-2">Seeded Demo Accounts (Click to Autofill)</p>
                <div class="space-y-1.5">
                    <button type="button" onclick="fillCreds('admin@smartstudent.edu','Admin@123')" class="flex w-full items-center justify-between rounded-lg bg-white px-2.5 py-1.5 border border-slate-200 hover:border-indigo-400 text-left">
                        <span><strong>Admin:</strong> admin@smartstudent.edu</span>
                        <span class="text-indigo-700 font-medium">Use</span>
                    </button>
                    <button type="button" onclick="fillCreds('lecturer@smartstudent.edu','Lecturer@123')" class="flex w-full items-center justify-between rounded-lg bg-white px-2.5 py-1.5 border border-slate-200 hover:border-indigo-400 text-left">
                        <span><strong>Lecturer:</strong> lecturer@smartstudent.edu</span>
                        <span class="text-indigo-700 font-medium">Use</span>
                    </button>
                    <button type="button" onclick="fillCreds('student@smartstudent.edu','Student@123')" class="flex w-full items-center justify-between rounded-lg bg-white px-2.5 py-1.5 border border-slate-200 hover:border-indigo-400 text-left">
                        <span><strong>Student:</strong> student@smartstudent.edu</span>
                        <span class="text-indigo-700 font-medium">Use</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillCreds(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
@endsection
