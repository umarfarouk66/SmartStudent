@extends('layouts.public')

@section('title', 'About SmartStudent')

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-xs sm:p-10">
            <span class="text-xs font-bold uppercase tracking-wider text-indigo-700">About the Platform</span>
            <h1 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">About SmartStudent</h1>
            <p class="mt-4 text-base text-slate-600 leading-relaxed">
                SmartStudent is a comprehensive, web-based Student Academic Management System engineered to eliminate manual paperwork, unify academic workflows, and give students instant, secure access to their academic records from mobile phones, tablets, and desktops.
            </p>

            <div class="mt-8 grid gap-6 sm:grid-cols-2">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <h2 class="text-base font-bold text-slate-900">Architecture &amp; Stack</h2>
                    <ul class="mt-3 space-y-2 text-sm text-slate-600">
                        <li>&bull; <strong>Backend:</strong> PHP 8.2 &amp; Laravel MVC Framework</li>
                        <li>&bull; <strong>Database:</strong> Relational MySQL 8.0 with 20+ normalized tables</li>
                        <li>&bull; <strong>Frontend:</strong> HTML5, CSS3, Tailwind CSS, Blade &amp; JavaScript</li>
                        <li>&bull; <strong>Security:</strong> Bcrypt hashing, CSRF protection, RBAC &amp; private file streaming</li>
                    </ul>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <h2 class="text-base font-bold text-slate-900">Seven HCI Design Principles</h2>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        Every workflow is built around <strong>Safety</strong>, <strong>Utility</strong>, <strong>Effectiveness</strong>, <strong>Efficiency</strong>, <strong>Usability</strong>, <strong>Appeal</strong>, and <strong>Accessibility</strong> — featuring confirmation guards, keyboard navigation, clear contrast, and printable reports.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
