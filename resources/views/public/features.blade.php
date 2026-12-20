@extends('layouts.public')

@section('title', 'System Features — SmartStudent')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-wider text-indigo-700">10 Integrated Modules</span>
            <h1 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Complete Academic Management Modules</h1>
            <p class="mt-3 text-slate-600">Every module in SmartStudent is connected through a single source of truth in MySQL.</p>
        </div>

        @php
            $modules = [
                ['title' => 'Authentication & Role Access', 'desc' => 'Secure encrypted login, password reset, and strict role-based access control for Admin, Lecturer, and Student accounts.'],
                ['title' => 'Student Management', 'desc' => 'Full student lifecycle records including matriculation numbers, departments, programmes, academic levels, and status control.'],
                ['title' => 'Course & Lecturer Allocation', 'desc' => 'Manage course codes, credit units, departments, levels, and semester lecturer assignments.'],
                ['title' => 'Online Course Registration', 'desc' => 'Eligibility verification, duplicate prevention, configurable min/max credit unit limits, and printable registration slips.'],
                ['title' => 'Result & GPA/CGPA Engine', 'desc' => 'CA + Exam score entry, automated total & grade calculation, controlled publication, and printable student transcripts.'],
                ['title' => 'Examination Timetable', 'desc' => 'Schedule exam dates, times, venues, and invigilators with automatic notifications to enrolled students.'],
                ['title' => 'Assignments & Grading', 'desc' => 'Lecturers publish briefs and attachments; students submit work online and receive scores with feedback.'],
                ['title' => 'Attendance Monitoring', 'desc' => 'Date-wise attendance recording per course with automatic attendance percentage calculation.'],
                ['title' => 'Announcements & Notifications', 'desc' => 'Institution-wide and course-targeted announcements linked to personal read/unread notifications.'],
                ['title' => 'Reports & Database Backup', 'desc' => 'Enrollment, result, and attendance reports with CSV exports and one-click SQL database backups.'],
            ];
        @endphp

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($modules as $idx => $mod)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-xs font-bold text-indigo-700">
                        {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <h2 class="mt-3 text-base font-bold text-slate-900">{{ $mod['title'] }}</h2>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $mod['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
