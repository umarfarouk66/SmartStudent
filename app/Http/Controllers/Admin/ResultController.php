<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseRegistration;
use App\Models\Notification;
use App\Models\Result;
use App\Models\Semester;
use App\Models\Student;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function index(Request $request): View
    {
        $semesters = Semester::with('academicSession')->orderByDesc('id')->get();
        $selectedSemesterId = (int) ($request->query('semester_id') ?: (Semester::current()?->id ?? 0));
        $courseId = $request->query('course_id');
        $status = $request->query('status');

        $results = Result::with(['student.user', 'course', 'semester.academicSession', 'lecturer.user'])
            ->when($selectedSemesterId, fn ($q) => $q->where('semester_id', $selectedSemesterId))
            ->when($courseId, fn ($q) => $q->where('course_id', $courseId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        $courses = Course::orderBy('code')->get();
        $students = Student::with('user')->where('status', 'active')->get();

        return view('admin.results.index', compact(
            'results',
            'semesters',
            'courses',
            'students',
            'selectedSemesterId',
            'courseId',
            'status'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $caMax = (float) SystemSetting::getValue('ca_max_score', 30);
        $examMax = (float) SystemSetting::getValue('exam_max_score', 70);

        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'ca_score' => ['required', 'numeric', 'min:0', "max:{$caMax}"],
            'exam_score' => ['required', 'numeric', 'min:0', "max:{$examMax}"],
            'publish_now' => ['nullable', 'boolean'],
        ]);

        $semester = Semester::findOrFail($validated['semester_id']);
        $eval = Result::evaluateScore((float) $validated['ca_score'], (float) $validated['exam_score']);
        $registration = CourseRegistration::where('student_id', $validated['student_id'])
            ->where('course_id', $validated['course_id'])
            ->where('semester_id', $semester->id)
            ->first();

        $publish = $request->boolean('publish_now');

        $result = Result::updateOrCreate([
            'student_id' => $validated['student_id'],
            'course_id' => $validated['course_id'],
            'semester_id' => $semester->id,
        ], [
            'course_registration_id' => $registration?->id,
            'academic_session_id' => $semester->academic_session_id,
            'ca_score' => $validated['ca_score'],
            'exam_score' => $validated['exam_score'],
            'total_score' => $eval['total_score'],
            'grade' => $eval['grade'],
            'grade_point' => $eval['grade_point'],
            'remark' => $eval['remark'],
            'status' => $publish ? Result::STATUS_PUBLISHED : Result::STATUS_SUBMITTED,
            'published_at' => $publish ? now() : null,
            'published_by' => $publish ? Auth::id() : null,
        ]);

        if ($publish) {
            $result->load(['student', 'course']);
            Notification::sendToUser(
                $result->student->user_id,
                'Result Published: '.$result->course->code,
                "Your {$result->course->code} result ({$result->grade}) has been published.",
                'result',
                route('student.results')
            );
        }

        return back()->with('success', 'Student result saved successfully.');
    }

    public function publishBulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'semester_id' => ['required', 'exists:semesters,id'],
            'course_id' => ['nullable', 'exists:courses,id'],
        ]);

        $query = Result::with(['student', 'course'])
            ->where('semester_id', $validated['semester_id'])
            ->where('status', '!=', Result::STATUS_PUBLISHED);

        if (! empty($validated['course_id'])) {
            $query->where('course_id', $validated['course_id']);
        }

        $resultsToPublish = $query->get();
        if ($resultsToPublish->isEmpty()) {
            return back()->with('info', 'No unpublished results matched the selected filter.');
        }

        foreach ($resultsToPublish as $result) {
            $result->update([
                'status' => Result::STATUS_PUBLISHED,
                'published_at' => now(),
                'published_by' => Auth::id(),
            ]);

            if ($result->student?->user_id) {
                Notification::sendToUser(
                    $result->student->user_id,
                    'Result Published: '.($result->course?->code ?? 'Course'),
                    "Your result for {$result->course?->code} ({$result->grade}) is now available.",
                    'result',
                    route('student.results')
                );
            }
        }

        return back()->with('success', $resultsToPublish->count().' result(s) published and students notified.');
    }

    public function togglePublish(Result $result): RedirectResponse
    {
        $isPublished = $result->status === Result::STATUS_PUBLISHED;
        $result->update([
            'status' => $isPublished ? Result::STATUS_SUBMITTED : Result::STATUS_PUBLISHED,
            'published_at' => $isPublished ? null : now(),
            'published_by' => $isPublished ? null : Auth::id(),
        ]);

        if (! $isPublished && $result->student?->user_id) {
            Notification::sendToUser(
                $result->student->user_id,
                'Result Published: '.($result->course?->code ?? 'Course'),
                "Your result for {$result->course?->code} ({$result->grade}) is now available.",
                'result',
                route('student.results')
            );
        }

        return back()->with('success', $isPublished ? 'Result unpublished.' : 'Result published.');
    }
}
