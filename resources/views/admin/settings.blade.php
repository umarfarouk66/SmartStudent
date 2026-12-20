@extends('layouts.portal')

@section('title', 'System Settings — SmartStudent')
@section('page-title', 'System Configuration & Database Backup')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Academic &amp; Grading Rules</h2>
            <form action="{{ route('admin.settings.update') }}" method="POST" class="mt-4 grid gap-4 sm:grid-cols-2">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700">Institution Name</label>
                    <input name="institution_name" type="text" value="{{ old('institution_name', $settings['institution_name']) }}" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Short Name / Acronym</label>
                    <input name="institution_short_name" type="text" value="{{ old('institution_short_name', $settings['institution_short_name']) }}" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Support Email</label>
                    <input name="contact_email" type="email" value="{{ old('contact_email', $settings['contact_email']) }}" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Support Phone</label>
                    <input name="contact_phone" type="text" value="{{ old('contact_phone', $settings['contact_phone']) }}" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Min Credit Units / Semester</label>
                    <input name="min_credit_units" type="number" min="1" max="30" value="{{ old('min_credit_units', $settings['min_credit_units']) }}" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Max Credit Units / Semester</label>
                    <input name="max_credit_units" type="number" min="1" max="40" value="{{ old('max_credit_units', $settings['max_credit_units']) }}" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">CA Max Score</label>
                    <input name="ca_max_score" type="number" min="0" max="100" value="{{ old('ca_max_score', $settings['ca_max_score']) }}" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Exam Max Score</label>
                    <input name="exam_max_score" type="number" min="0" max="100" value="{{ old('exam_max_score', $settings['exam_max_score']) }}" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2 pt-2">
                    <button type="submit" class="rounded-xl bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Save Configuration</button>
                </div>
            </form>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h2 class="text-base font-bold text-slate-900">Database Backup</h2>
                <p class="mt-2 text-sm text-slate-600">Download a full SQL snapshot of the SmartStudent MySQL database for disaster recovery.</p>
                <a href="{{ route('admin.settings.backup') }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                    Download SQL Backup
                </a>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h2 class="text-base font-bold text-slate-900 mb-3">Active Grading Scale (5.0)</h2>
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-slate-200 text-slate-500">
                        <tr><th class="py-1.5">Min Score</th><th class="py-1.5">Grade</th><th class="py-1.5">Point</th><th class="py-1.5">Remark</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($gradingScale as $band)
                            <tr>
                                <td class="py-1.5">{{ $band['min'] }}+</td>
                                <td class="py-1.5 font-bold">{{ $band['grade'] }}</td>
                                <td class="py-1.5">{{ number_format($band['point'], 1) }}</td>
                                <td class="py-1.5 text-slate-600">{{ $band['remark'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
