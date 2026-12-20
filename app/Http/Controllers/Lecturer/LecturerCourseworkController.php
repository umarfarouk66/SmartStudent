<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\CourseRegistration;
use App\Models\Lecturer;
use App\Models\Notification;
use App\Models\Result;
use App\Models\Semester;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LecturerCourseworkController extends Controller
{
    protected function currentLecturer(): Lecturer
    {
        return Auth::user()->lecturer()->with('user')->firstOrFail();
    }

    public function assignments(): View
    {
        $lecturer = $this->currentLecturer();
        $currentSemester = Semester::current();
        $courses = Course::whereIn('id', $lecturer->courseAssignments()->pluck('course_id'))->orderBy('code')->get();

        $assignments = Assignment::with(['course', 'semester'])
            ->withCount('submissions')
            ->where('lecturer_id', $lecturer->id)
            ->latest()
            ->paginate(15);

        return view('lecturer.assignments.index', compact('courses', 'assignments', 'currentSemester'));
    }

    public function storeAssignment(Request $request): RedirectResponse
    {
        $lecturer = $this->currentLecturer();
        $currentSemester = Semester::current();

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:4000'],
            'max_score' => ['required', 'numeric', 'min:1', 'max:100'],
            'deadline' => ['required', 'date'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,txt,zip', 'max:10240'],
        ]);

        abort_unless($lecturer->teachesCourse((int) $validated['course_id']), 403, 'Not authorized for this course.');
        abort_unless($currentSemester !== null, 422, 'No active semester configured.');

        $attachmentPath = null;
        $attachmentName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('assignment-instructions', 'local');
            $attachmentName = $file->getClientOriginalName();
        }

        $assignment = Assignment::create([
            'course_id' => $validated['course_id'],
            'lecturer_id' => $lecturer->id,
            'academic_session_id' => $currentSemester->academic_session_id,
            'semester_id' => $currentSemester->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'max_score' => $validated['max_score'],
            'deadline' => $validated['deadline'],
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'is_published' => true,
        ]);

        $course = Course::find($validated['course_id']);
        $registrations = CourseRegistration::with('student')
            ->where('course_id', $validated['course_id'])
            ->where('semester_id', $currentSemester->id)
            ->where('status', CourseRegistration::STATUS_REGISTERED)
            ->get();

        foreach ($registrations as $reg) {
            if ($reg->student?->user_id) {
                Notification::sendToUser(
                    $reg->student->user_id,
                    "New Assignment: {$course?->code}",
                    "{$assignment->title} (Due: {$assignment->deadline->format('M d, Y H:i')})",
                    'assignment',
                    route('student.assignments')
                );
            }
        }

        return back()->with('success', 'Assignment created and students notified.');
    }

    public function deleteAssignment(Assignment $assignment): RedirectResponse
    {
        $lecturer = $this->currentLecturer();
        abort_unless($assignment->lecturer_id === $lecturer->id, 403);

        if ($assignment->attachment_path && Storage::disk('local')->exists($assignment->attachment_path)) {
            Storage::disk('local')->delete($assignment->attachment_path);
        }
        $assignment->delete();

        return back()->with('success', 'Assignment deleted.');
    }

    public function submissions(Request $request): View
    {
        $lecturer = $this->currentLecturer();
        $assignmentId = $request->query('assignment_id');

        $assignments = Assignment::with('course')
            ->where('lecturer_id', $lecturer->id)
            ->latest()
            ->get();

        $submissions = AssignmentSubmission::with(['assignment.course', 'student.user'])
            ->whereHas('assignment', fn ($q) => $q->where('lecturer_id', $lecturer->id))
            ->when($assignmentId, fn ($q) => $q->where('assignment_id', $assignmentId))
            ->latest('submitted_at')
            ->paginate(20)
            ->withQueryString();

        return view('lecturer.submissions.index', compact('assignments', 'submissions', 'assignmentId'));
    }

    public function gradeSubmission(Request $request, AssignmentSubmission $submission): RedirectResponse
    {
        $lecturer = $this->currentLecturer();
        abort_unless($submission->assignment->lecturer_id === $lecturer->id, 403);

        $maxScore = (float) $submission->assignment->max_score;
        $validated = $request->validate([
            'score' => ['required', 'numeric', 'min:0', "max:{$maxScore}"],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ]);

        $submission->update([
            'score' => $validated['score'],
            'feedback' => $validated['feedback'] ?? null,
            'graded_by' => $lecturer->id,
            'graded_at' => now(),
            'status' => AssignmentSubmission::STATUS_GRADED,
        ]);

        if ($submission->student?->user_id) {
            Notification::sendToUser(
                $submission->student->user_id,
                'Assignment Graded: '.$submission->assignment->title,
                "You scored {$validated['score']} / {$maxScore}.",
                'assignment',
                route('student.assignments')
            );
        }

        return back()->with('success', 'Submission graded and student notified.');
    }

    public function results(Request $request): View
    {
        $lecturer = $this->currentLecturer();
        $currentSemester = Semester::current();
        $courses = Course::whereIn('id', $lecturer->courseAssignments()->pluck('course_id'))->orderBy('code')->get();
        $selectedCourseId = (int) ($request->query('course_id') ?: ($courses->first()?->id ?? 0));

        $caMax = (float) SystemSetting::getValue('ca_max_score', 30);
        $examMax = (float) SystemSetting::getValue('exam_max_score', 70);

        $registrations = collect();
        $existingResults = collect();

        if ($selectedCourseId && $currentSemester) {
            abort_unless($lecturer->teachesCourse($selectedCourseId), 403, 'Not authorized for this course.');

            $registrations = CourseRegistration::with('student.user')
                ->where('course_id', $selectedCourseId)
                ->where('semester_id', $currentSemester->id)
                ->where('status', CourseRegistration::STATUS_REGISTERED)
                ->get();

            $existingResults = Result::where('course_id', $selectedCourseId)
                ->where('semester_id', $currentSemester->id)
                ->get()
                ->keyBy('student_id');
        }

        return view('lecturer.results.index', compact(
            'courses',
            'selectedCourseId',
            'currentSemester',
            'registrations',
            'existingResults',
            'caMax',
            'examMax'
        ));
    }

    public function saveResults(Request $request): RedirectResponse
    {
        $lecturer = $this->currentLecturer();
        $currentSemester = Semester::current();
        abort_unless($currentSemester !== null, 422, 'No active semester.');

        $caMax = (float) SystemSetting::getValue('ca_max_score', 30);
        $examMax = (float) SystemSetting::getValue('exam_max_score', 70);

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'action_mode' => ['required', Rule::in(['draft', 'submit'])],
            'scores' => ['required', 'array'],
            'scores.*.ca_score' => ['required', 'numeric', 'min:0', "max:{$caMax}"],
            'scores.*.exam_score' => ['required', 'numeric', 'min:0', "max:{$examMax}"],
        ]);

        $courseId = (int) $validated['course_id'];
        abort_unless($lecturer->teachesCourse($courseId), 403, 'Not authorized for this course.');

        $status = $validated['action_mode'] === 'submit' ? Result::STATUS_SUBMITTED : Result::STATUS_DRAFT;

        foreach ($validated['scores'] as $studentId => $scoreData) {
            $reg = CourseRegistration::where('student_id', (int) $studentId)
                ->where('course_id', $courseId)
                ->where('semester_id', $currentSemester->id)
                ->where('status', CourseRegistration::STATUS_REGISTERED)
                ->first();

            if (! $reg) {
                continue;
            }

            $existing = Result::where('student_id', (int) $studentId)
                ->where('course_id', $courseId)
                ->where('semester_id', $currentSemester->id)
                ->first();

            if ($existing && $existing->status === Result::STATUS_PUBLISHED) {
                continue;
            }

            $eval = Result::evaluateScore((float) $scoreData['ca_score'], (float) $scoreData['exam_score']);

            Result::updateOrCreate([
                'student_id' => (int) $studentId,
                'course_id' => $courseId,
                'semester_id' => $currentSemester->id,
            ], [
                'course_registration_id' => $reg->id,
                'academic_session_id' => $currentSemester->academic_session_id,
                'lecturer_id' => $lecturer->id,
                'ca_score' => $scoreData['ca_score'],
                'exam_score' => $scoreData['exam_score'],
                'total_score' => $eval['total_score'],
                'grade' => $eval['grade'],
                'grade_point' => $eval['grade_point'],
                'remark' => $eval['remark'],
                'status' => $status,
            ]);
        }

        return back()->with('success', $status === Result::STATUS_SUBMITTED
            ? 'Results submitted to administration for approval & publication.'
            : 'Result scores saved as draft.');
    }

    public function attendance(Request $request): View
    {
        $lecturer = $this->currentLecturer();
        $currentSemester = Semester::current();
        $courses = Course::whereIn('id', $lecturer->courseAssignments()->pluck('course_id'))->orderBy('code')->get();
        $selectedCourseId = (int) ($request->query('course_id') ?: ($courses->first()?->id ?? 0));
        $attendanceDate = $request->query('attendance_date', now()->toDateString());

        $registrations = collect();
        $existingAttendance = collect();
        $attendanceStats = [];

        if ($selectedCourseId && $currentSemester) {
            abort_unless($lecturer->teachesCourse($selectedCourseId), 403, 'Not authorized for this course.');

            $registrations = CourseRegistration::with('student.user')
                ->where('course_id', $selectedCourseId)
                ->where('semester_id', $currentSemester->id)
                ->where('status', CourseRegistration::STATUS_REGISTERED)
                ->get();

            $existingAttendance = Attendance::where('course_id', $selectedCourseId)
                ->where('attendance_date', $attendanceDate)
                ->get()
                ->keyBy('student_id');

            $allRecords = Attendance::where('course_id', $selectedCourseId)
                ->where('semester_id', $currentSemester->id)
                ->get()
                ->groupBy('student_id');

            foreach ($registrations as $reg) {
                $recs = $allRecords->get($reg->student_id, collect());
                $total = $recs->count();
                $attended = $recs->whereIn('status', [Attendance::STATUS_PRESENT, Attendance::STATUS_LATE])->count();
                $attendanceStats[$reg->student_id] = [
                    'total' => $total,
                    'attended' => $attended,
                    'percentage' => $total > 0 ? round(($attended / $total) * 100, 1) : 100.0,
                ];
            }
        }

        return view('lecturer.attendance.index', compact(
            'courses',
            'selectedCourseId',
            'attendanceDate',
            'currentSemester',
            'registrations',
            'existingAttendance',
            'attendanceStats'
        ));
    }

    public function saveAttendance(Request $request): RedirectResponse
    {
        $lecturer = $this->currentLecturer();
        $currentSemester = Semester::current();
        abort_unless($currentSemester !== null, 422, 'No active semester.');

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'attendance_date' => ['required', 'date'],
            'records' => ['required', 'array'],
            'records.*.status' => ['required', Rule::in(['present', 'absent', 'late', 'excused'])],
            'records.*.remarks' => ['nullable', 'string', 'max:200'],
        ]);

        $courseId = (int) $validated['course_id'];
        abort_unless($lecturer->teachesCourse($courseId), 403);

        foreach ($validated['records'] as $studentId => $entry) {
            Attendance::updateOrCreate([
                'course_id' => $courseId,
                'student_id' => (int) $studentId,
                'attendance_date' => $validated['attendance_date'],
            ], [
                'lecturer_id' => $lecturer->id,
                'academic_session_id' => $currentSemester->academic_session_id,
                'semester_id' => $currentSemester->id,
                'status' => $entry['status'],
                'remarks' => $entry['remarks'] ?? null,
            ]);
        }

        return back()->with('success', "Attendance recorded for {$validated['attendance_date']}.");
    }
}
