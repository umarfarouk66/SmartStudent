<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\CourseAssignment;
use App\Models\CourseMaterial;
use App\Models\CourseRegistration;
use App\Models\ExaminationTimetable;
use App\Models\Notification;
use App\Models\Result;
use App\Models\Semester;
use App\Models\Student;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    protected function currentStudent(): Student
    {
        return Auth::user()->student()
            ->with(['user', 'department.faculty', 'programme', 'level', 'admissionSession'])
            ->firstOrFail();
    }

    public function dashboard(): View
    {
        $student = $this->currentStudent();
        $currentSemester = Semester::current();

        $registeredCourses = CourseRegistration::with(['course.department'])
            ->where('student_id', $student->id)
            ->when($currentSemester, fn ($q) => $q->where('semester_id', $currentSemester->id))
            ->where('status', CourseRegistration::STATUS_REGISTERED)
            ->get();

        $registeredCourseIds = $registeredCourses->pluck('course_id');
        $totalUnits = $registeredCourses->sum(fn ($reg) => (int) ($reg->course?->credit_units ?? 0));

        $publishedResults = Result::with('course')
            ->where('student_id', $student->id)
            ->where('status', Result::STATUS_PUBLISHED)
            ->get();

        $cgpa = Result::computeGpaFromCollection($publishedResults);

        $upcomingExams = $currentSemester
            ? ExaminationTimetable::with('course')
                ->where('semester_id', $currentSemester->id)
                ->whereIn('course_id', $registeredCourseIds)
                ->orderBy('exam_date')
                ->take(4)
                ->get()
            : collect();

        $pendingAssignments = Assignment::with('course')
            ->whereIn('course_id', $registeredCourseIds)
            ->when($currentSemester, fn ($q) => $q->where('semester_id', $currentSemester->id))
            ->where('is_published', true)
            ->whereDoesntHave('submissions', fn ($sq) => $sq->where('student_id', $student->id))
            ->orderBy('deadline')
            ->take(5)
            ->get();

        $attendanceRecords = Attendance::where('student_id', $student->id)
            ->when($currentSemester, fn ($q) => $q->where('semester_id', $currentSemester->id))
            ->get();
        $attTotal = $attendanceRecords->count();
        $attPresent = $attendanceRecords->whereIn('status', [Attendance::STATUS_PRESENT, Attendance::STATUS_LATE])->count();
        $attendanceRate = $attTotal > 0 ? round(($attPresent / $attTotal) * 100, 1) : 100.0;

        $unreadNotificationsCount = Notification::where('user_id', Auth::id())->whereNull('read_at')->count();

        $announcements = Announcement::with(['author', 'course'])
            ->where(function ($q) use ($registeredCourseIds, $student) {
                $q->where('target_role', 'all')
                    ->orWhere(function ($sq) use ($student) {
                        $sq->where('target_role', 'student')
                            ->where(fn ($dq) => $dq->whereNull('department_id')->orWhere('department_id', $student->department_id));
                    })
                    ->orWhereIn('course_id', $registeredCourseIds);
            })
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('student.dashboard', compact(
            'student',
            'currentSemester',
            'registeredCourses',
            'totalUnits',
            'cgpa',
            'upcomingExams',
            'pendingAssignments',
            'attendanceRate',
            'unreadNotificationsCount',
            'announcements'
        ));
    }

    public function profile(): View
    {
        $student = $this->currentStudent();

        return view('student.profile', compact('student'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $student = $this->currentStudent();

        $validated = $request->validate([
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'guardian_name' => ['nullable', 'string', 'max:150'],
            'guardian_phone' => ['nullable', 'string', 'max:30'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $userData = ['phone' => $validated['phone'] ?? null];
        if ($request->hasFile('avatar')) {
            if ($student->user->avatar && Storage::disk('public')->exists($student->user->avatar)) {
                Storage::disk('public')->delete($student->user->avatar);
            }
            $userData['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $student->user->update($userData);
        $student->update([
            'address' => $validated['address'] ?? null,
            'guardian_name' => $validated['guardian_name'] ?? null,
            'guardian_phone' => $validated['guardian_phone'] ?? null,
        ]);

        return back()->with('success', 'Your personal profile details have been updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        Auth::user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function registration(): View
    {
        $student = $this->currentStudent();
        $currentSemester = Semester::current();
        $minUnits = (int) SystemSetting::getValue('min_credit_units', 12);
        $maxUnits = (int) SystemSetting::getValue('max_credit_units', 24);

        $registered = collect();
        $eligibleCourses = collect();

        if ($currentSemester) {
            $registered = CourseRegistration::with(['course.department', 'course.level'])
                ->where('student_id', $student->id)
                ->where('semester_id', $currentSemester->id)
                ->where('status', CourseRegistration::STATUS_REGISTERED)
                ->get();

            $registeredIds = $registered->pluck('course_id');

            $eligibleCourses = Course::with(['department', 'level'])
                ->where('is_active', true)
                ->where('semester_number', $currentSemester->semester_number)
                ->where(function ($q) use ($student) {
                    $q->where(function ($dq) use ($student) {
                        $dq->where('department_id', $student->department_id)
                            ->whereHas('level', fn ($lq) => $lq->where('sort_order', '<=', $student->level->sort_order));
                    })->orWhere(function ($eq) use ($student) {
                        $eq->where('is_elective', true)
                            ->where('level_id', $student->level_id);
                    });
                })
                ->whereNotIn('id', $registeredIds)
                ->orderBy('code')
                ->get();
        }

        $totalUnits = $registered->sum(fn ($r) => (int) ($r->course?->credit_units ?? 0));

        return view('student.registration', compact(
            'student',
            'currentSemester',
            'registered',
            'eligibleCourses',
            'totalUnits',
            'minUnits',
            'maxUnits'
        ));
    }

    public function registerCourses(Request $request): RedirectResponse
    {
        $student = $this->currentStudent();
        $currentSemester = Semester::current();

        if (! $currentSemester || ! $currentSemester->isRegistrationOpen()) {
            return back()->withErrors(['registration' => 'Course registration is currently closed for this semester.']);
        }

        $validated = $request->validate([
            'course_ids' => ['required', 'array', 'min:1'],
            'course_ids.*' => ['integer', 'exists:courses,id'],
        ]);

        $minUnits = (int) SystemSetting::getValue('min_credit_units', 12);
        $maxUnits = (int) SystemSetting::getValue('max_credit_units', 24);

        $existingRegs = CourseRegistration::with('course')
            ->where('student_id', $student->id)
            ->where('semester_id', $currentSemester->id)
            ->where('status', CourseRegistration::STATUS_REGISTERED)
            ->get();

        $existingIds = $existingRegs->pluck('course_id')->all();
        $existingUnits = $existingRegs->sum(fn ($r) => (int) ($r->course?->credit_units ?? 0));

        $selectedIds = array_unique(array_map('intval', $validated['course_ids']));
        $duplicates = array_intersect($selectedIds, $existingIds);
        if (! empty($duplicates)) {
            return back()->withErrors(['course_ids' => 'Duplicate course registration detected. One or more selected courses are already registered.']);
        }

        $selectedCourses = Course::with('level')->whereIn('id', $selectedIds)->where('is_active', true)->get();
        if ($selectedCourses->count() !== count($selectedIds)) {
            return back()->withErrors(['course_ids' => 'One or more selected courses are inactive or invalid.']);
        }

        foreach ($selectedCourses as $course) {
            $eligible = $course->semester_number === $currentSemester->semester_number
                && (
                    ($course->department_id === $student->department_id && $course->level->sort_order <= $student->level->sort_order)
                    || ($course->is_elective && $course->level_id === $student->level_id)
                );

            if (! $eligible) {
                return back()->withErrors(['course_ids' => "You are not eligible to register for {$course->code} ({$course->title})."]);
            }
        }

        $addedUnits = $selectedCourses->sum('credit_units');
        $newTotalUnits = $existingUnits + $addedUnits;

        if ($newTotalUnits > $maxUnits) {
            return back()->withErrors(['course_ids' => "Credit unit limit exceeded: total would be {$newTotalUnits} units, maximum allowed is {$maxUnits} units."]);
        }

        if ($newTotalUnits < $minUnits) {
            return back()->withErrors(['course_ids' => "Minimum credit unit requirement not met: total is {$newTotalUnits} units, minimum required is {$minUnits} units."]);
        }

        foreach ($selectedCourses as $course) {
            CourseRegistration::updateOrCreate([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'semester_id' => $currentSemester->id,
            ], [
                'academic_session_id' => $currentSemester->academic_session_id,
                'status' => CourseRegistration::STATUS_REGISTERED,
                'registered_at' => now(),
            ]);
        }

        return back()->with('success', 'Courses registered successfully (Total: '.$newTotalUnits.' credit units).');
    }

    public function dropCourse(CourseRegistration $registration): RedirectResponse
    {
        $student = $this->currentStudent();
        abort_unless($registration->student_id === $student->id, 403);

        $currentSemester = Semester::current();
        if (! $currentSemester || $registration->semester_id !== $currentSemester->id || ! $currentSemester->isRegistrationOpen()) {
            return back()->withErrors(['registration' => 'Course registration is closed; courses cannot be dropped.']);
        }

        $registration->delete();

        return back()->with('success', 'Course dropped from your semester registration.');
    }

    public function registrationSlip(): View
    {
        $student = $this->currentStudent();
        $currentSemester = Semester::current();

        $registrations = CourseRegistration::with('course.department')
            ->where('student_id', $student->id)
            ->when($currentSemester, fn ($q) => $q->where('semester_id', $currentSemester->id))
            ->where('status', CourseRegistration::STATUS_REGISTERED)
            ->get();

        $totalUnits = $registrations->sum(fn ($r) => (int) ($r->course?->credit_units ?? 0));
        $institutionName = SystemSetting::getValue('institution_name', 'SmartStudent University');

        return view('student.registration-slip', compact('student', 'currentSemester', 'registrations', 'totalUnits', 'institutionName'));
    }

    public function courses(): View
    {
        $student = $this->currentStudent();
        $currentSemester = Semester::current();

        $registrations = CourseRegistration::with(['course.department', 'course.level'])
            ->where('student_id', $student->id)
            ->when($currentSemester, fn ($q) => $q->where('semester_id', $currentSemester->id))
            ->where('status', CourseRegistration::STATUS_REGISTERED)
            ->get();

        $courseIds = $registrations->pluck('course_id');

        $lecturersByCourse = CourseAssignment::with('lecturer.user')
            ->whereIn('course_id', $courseIds)
            ->when($currentSemester, fn ($q) => $q->where('semester_id', $currentSemester->id))
            ->get()
            ->groupBy('course_id');

        $materialsByCourse = CourseMaterial::with('lecturer.user')
            ->whereIn('course_id', $courseIds)
            ->latest()
            ->get()
            ->groupBy('course_id');

        return view('student.courses', compact('student', 'currentSemester', 'registrations', 'lecturersByCourse', 'materialsByCourse'));
    }

    public function results(Request $request): View
    {
        $student = $this->currentStudent();

        $allPublished = Result::with(['course', 'semester.academicSession'])
            ->where('student_id', $student->id)
            ->where('status', Result::STATUS_PUBLISHED)
            ->get();

        $semesters = $allPublished->pluck('semester')->filter()->unique('id')->sortByDesc('id')->values();
        $selectedSemesterId = $request->query('semester_id');

        $filteredResults = $selectedSemesterId
            ? $allPublished->where('semester_id', (int) $selectedSemesterId)
            : $allPublished;

        $semesterGpa = Result::computeGpaFromCollection($filteredResults);
        $cgpa = Result::computeGpaFromCollection($allPublished);
        $totalUnits = $filteredResults->sum(fn ($r) => (int) ($r->course?->credit_units ?? 0));

        return view('student.results', compact(
            'student',
            'semesters',
            'selectedSemesterId',
            'filteredResults',
            'semesterGpa',
            'cgpa',
            'totalUnits'
        ));
    }

    public function resultSlip(Request $request): View
    {
        $student = $this->currentStudent();
        $selectedSemesterId = $request->query('semester_id');

        $allPublished = Result::with(['course', 'semester.academicSession'])
            ->where('student_id', $student->id)
            ->where('status', Result::STATUS_PUBLISHED)
            ->get();

        $results = $selectedSemesterId
            ? $allPublished->where('semester_id', (int) $selectedSemesterId)
            : $allPublished;

        $selectedSemester = $selectedSemesterId ? Semester::with('academicSession')->find($selectedSemesterId) : null;
        $gpa = Result::computeGpaFromCollection($results);
        $cgpa = Result::computeGpaFromCollection($allPublished);
        $totalUnits = $results->sum(fn ($r) => (int) ($r->course?->credit_units ?? 0));
        $institutionName = SystemSetting::getValue('institution_name', 'SmartStudent University');

        return view('student.result-slip', compact(
            'student',
            'results',
            'selectedSemester',
            'gpa',
            'cgpa',
            'totalUnits',
            'institutionName'
        ));
    }

    public function timetable(): View
    {
        $student = $this->currentStudent();
        $currentSemester = Semester::current();

        $registeredCourseIds = CourseRegistration::where('student_id', $student->id)
            ->when($currentSemester, fn ($q) => $q->where('semester_id', $currentSemester->id))
            ->where('status', CourseRegistration::STATUS_REGISTERED)
            ->pluck('course_id');

        $exams = $currentSemester
            ? ExaminationTimetable::with('course')
                ->where('semester_id', $currentSemester->id)
                ->whereIn('course_id', $registeredCourseIds)
                ->orderBy('exam_date')
                ->orderBy('start_time')
                ->get()
            : collect();

        return view('student.timetable', compact('student', 'currentSemester', 'exams'));
    }

    public function assignments(): View
    {
        $student = $this->currentStudent();
        $currentSemester = Semester::current();

        $registeredCourseIds = CourseRegistration::where('student_id', $student->id)
            ->when($currentSemester, fn ($q) => $q->where('semester_id', $currentSemester->id))
            ->where('status', CourseRegistration::STATUS_REGISTERED)
            ->pluck('course_id');

        $assignments = Assignment::with(['course', 'lecturer.user'])
            ->whereIn('course_id', $registeredCourseIds)
            ->when($currentSemester, fn ($q) => $q->where('semester_id', $currentSemester->id))
            ->where('is_published', true)
            ->orderBy('deadline')
            ->get();

        $submissions = AssignmentSubmission::where('student_id', $student->id)
            ->whereIn('assignment_id', $assignments->pluck('id'))
            ->get()
            ->keyBy('assignment_id');

        return view('student.assignments', compact('student', 'assignments', 'submissions'));
    }

    public function submitAssignment(Request $request, Assignment $assignment): RedirectResponse
    {
        $student = $this->currentStudent();

        $isRegistered = CourseRegistration::where('student_id', $student->id)
            ->where('course_id', $assignment->course_id)
            ->where('semester_id', $assignment->semester_id)
            ->where('status', CourseRegistration::STATUS_REGISTERED)
            ->exists();

        abort_unless($isRegistered && $assignment->is_published, 403, 'You are not enrolled in this course.');

        $validated = $request->validate([
            'submission_text' => ['nullable', 'string', 'max:5000'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,txt,zip', 'max:10240'],
        ]);

        if (empty($validated['submission_text']) && ! $request->hasFile('file')) {
            return back()->withErrors(['submission_text' => 'Please enter a text response or attach a submission file.']);
        }

        $existing = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existing && $existing->status === AssignmentSubmission::STATUS_GRADED) {
            return back()->withErrors(['submission_text' => 'This assignment has already been graded and cannot be resubmitted.']);
        }

        $filePath = $existing?->file_path;
        $fileName = $existing?->file_name;
        if ($request->hasFile('file')) {
            if ($filePath && Storage::disk('local')->exists($filePath)) {
                Storage::disk('local')->delete($filePath);
            }
            $file = $request->file('file');
            $filePath = $file->store('assignment-submissions', 'local');
            $fileName = $file->getClientOriginalName();
        }

        $status = $assignment->isPastDeadline()
            ? AssignmentSubmission::STATUS_LATE
            : AssignmentSubmission::STATUS_SUBMITTED;

        AssignmentSubmission::updateOrCreate([
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
        ], [
            'submission_text' => $validated['submission_text'] ?? null,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'submitted_at' => now(),
            'status' => $status,
        ]);

        return back()->with('success', $status === AssignmentSubmission::STATUS_LATE
            ? 'Assignment submitted (marked as late submission).'
            : 'Assignment submitted successfully.');
    }

    public function attendance(): View
    {
        $student = $this->currentStudent();
        $currentSemester = Semester::current();

        $records = Attendance::with(['course', 'lecturer.user'])
            ->where('student_id', $student->id)
            ->when($currentSemester, fn ($q) => $q->where('semester_id', $currentSemester->id))
            ->orderByDesc('attendance_date')
            ->get();

        $courseSummary = $records->groupBy('course_id')->map(function ($group) {
            $total = $group->count();
            $present = $group->whereIn('status', [Attendance::STATUS_PRESENT, Attendance::STATUS_LATE])->count();

            return [
                'course' => $group->first()->course,
                'total' => $total,
                'present' => $present,
                'absent' => $group->where('status', Attendance::STATUS_ABSENT)->count(),
                'excused' => $group->where('status', Attendance::STATUS_EXCUSED)->count(),
                'percentage' => $total > 0 ? round(($present / $total) * 100, 1) : 100.0,
            ];
        });

        return view('student.attendance', compact('student', 'currentSemester', 'records', 'courseSummary'));
    }

    public function notifications(): View
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('student.notifications', compact('notifications'));
    }

    public function markNotificationRead(Notification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === Auth::id(), 403);
        if (! $notification->read_at) {
            $notification->update(['read_at' => now()]);
        }

        if ($notification->action_url) {
            return redirect()->to($notification->action_url);
        }

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllNotificationsRead(): RedirectResponse
    {
        Notification::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
