@extends('layouts.public')

@section('title', 'Student Registration — SmartStudent')

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-12 sm:px-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-700 text-lg font-bold text-white shadow-sm">S</div>
                <h1 class="mt-4 text-2xl font-bold text-slate-900">Student Account Registration</h1>
                <p class="mt-1 text-sm text-slate-500">Create your SmartStudent portal account to register courses and access academic records.</p>
            </div>

            <div class="mt-6">
                @include('partials.alerts')

                <form action="{{ route('register.store') }}" method="POST" class="space-y-5" novalidate>
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700">Full Name <span class="text-rose-600">*</span></label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                                placeholder="e.g. Ibrahim Musa"
                                class="mt-1 block w-full rounded-xl border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                            @error('name')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="matric_number" class="block text-sm font-medium text-slate-700">Matriculation Number <span class="text-rose-600">*</span></label>
                            <input id="matric_number" name="matric_number" type="text" value="{{ old('matric_number') }}" required
                                placeholder="e.g. SSU/2025/CSC/010"
                                class="mt-1 block w-full rounded-xl border {{ $errors->has('matric_number') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm uppercase focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                            @error('matric_number')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700">Email Address <span class="text-rose-600">*</span></label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                                placeholder="student@smartstudent.edu"
                                class="mt-1 block w-full rounded-xl border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                            @error('email')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-slate-700">Phone Number <span class="text-rose-600">*</span></label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel"
                                placeholder="+234 800 000 0000"
                                class="mt-1 block w-full rounded-xl border {{ $errors->has('phone') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                            @error('phone')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="faculty_id" class="block text-sm font-medium text-slate-700">Faculty <span class="text-rose-600">*</span></label>
                            <select id="faculty_id" name="faculty_id" required
                                class="mt-1 block w-full rounded-xl border {{ $errors->has('faculty_id') ? 'border-rose-400' : 'border-slate-300' }} bg-white px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                <option value="">Select Faculty</option>
                                @foreach ($faculties as $faculty)
                                    <option value="{{ $faculty->id }}" @selected(old('faculty_id') == $faculty->id)>{{ $faculty->name }}</option>
                                @endforeach
                            </select>
                            @error('faculty_id')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="department_id" class="block text-sm font-medium text-slate-700">Department <span class="text-rose-600">*</span></label>
                            <select id="department_id" name="department_id" required
                                class="mt-1 block w-full rounded-xl border {{ $errors->has('department_id') ? 'border-rose-400' : 'border-slate-300' }} bg-white px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                <option value="">Select Department</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}" data-faculty="{{ $department->faculty_id }}" @selected(old('department_id') == $department->id)>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('department_id')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="programme_id" class="block text-sm font-medium text-slate-700">Programme <span class="text-rose-600">*</span></label>
                            <select id="programme_id" name="programme_id" required
                                class="mt-1 block w-full rounded-xl border {{ $errors->has('programme_id') ? 'border-rose-400' : 'border-slate-300' }} bg-white px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                <option value="">Select Programme</option>
                                @foreach ($programmes as $programme)
                                    <option value="{{ $programme->id }}" data-department="{{ $programme->department_id }}" @selected(old('programme_id') == $programme->id)>
                                        {{ $programme->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('programme_id')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="level_id" class="block text-sm font-medium text-slate-700">Academic Level <span class="text-rose-600">*</span></label>
                            <select id="level_id" name="level_id" required
                                class="mt-1 block w-full rounded-xl border {{ $errors->has('level_id') ? 'border-rose-400' : 'border-slate-300' }} bg-white px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                <option value="">Select Level</option>
                                @foreach ($levels as $level)
                                    <option value="{{ $level->id }}" @selected(old('level_id') == $level->id)>{{ $level->name }}</option>
                                @endforeach
                            </select>
                            @error('level_id')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="admission_session_id" class="block text-sm font-medium text-slate-700">Academic Session <span class="text-rose-600">*</span></label>
                            <select id="admission_session_id" name="admission_session_id" required
                                class="mt-1 block w-full rounded-xl border {{ $errors->has('admission_session_id') ? 'border-rose-400' : 'border-slate-300' }} bg-white px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                <option value="">Select Academic Session</option>
                                @foreach ($sessions as $session)
                                    <option value="{{ $session->id }}" @selected(old('admission_session_id') == $session->id || (!old('admission_session_id') && $session->is_current))>
                                        {{ $session->name }}{{ $session->is_current ? ' (Current)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('admission_session_id')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-700">Password <span class="text-rose-600">*</span></label>
                            <input id="password" name="password" type="password" required autocomplete="new-password"
                                placeholder="Minimum 8 characters"
                                class="mt-1 block w-full rounded-xl border {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                            @error('password')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirm Password <span class="text-rose-600">*</span></label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                                placeholder="Re-enter password"
                                class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        </div>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-indigo-700 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                        Create Student Account
                    </button>
                </form>

                <div class="mt-5 border-t border-slate-200 pt-4 text-center text-sm text-slate-600">
                    Already registered?
                    <a href="{{ route('login') }}" class="font-semibold text-indigo-700 hover:underline">Back to Portal Login</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const facultySelect = document.getElementById('faculty_id');
            const deptSelect = document.getElementById('department_id');
            const progSelect = document.getElementById('programme_id');
            if (!facultySelect || !deptSelect || !progSelect) return;

            const deptOptions = Array.from(deptSelect.querySelectorAll('option[data-faculty]'));
            const progOptions = Array.from(progSelect.querySelectorAll('option[data-department]'));

            function filterDepartments(preserveSelection) {
                const facultyId = facultySelect.value;
                deptOptions.forEach(opt => {
                    const match = !facultyId || opt.dataset.faculty === facultyId;
                    opt.hidden = !match;
                    opt.disabled = !match;
                });
                const selectedDept = deptSelect.options[deptSelect.selectedIndex];
                if (!preserveSelection || (selectedDept && selectedDept.disabled)) {
                    deptSelect.value = '';
                }
                filterProgrammes(preserveSelection);
            }

            function filterProgrammes(preserveSelection) {
                const deptId = deptSelect.value;
                progOptions.forEach(opt => {
                    const match = !deptId || opt.dataset.department === deptId;
                    opt.hidden = !match;
                    opt.disabled = !match;
                });
                const selectedProg = progSelect.options[progSelect.selectedIndex];
                if (!preserveSelection || (selectedProg && selectedProg.disabled)) {
                    progSelect.value = '';
                }
            }

            facultySelect.addEventListener('change', () => filterDepartments(false));
            deptSelect.addEventListener('change', () => filterProgrammes(false));

            filterDepartments(true);
        })();
    </script>
@endsection
