<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseRegistration;
use App\Models\ExaminationTimetable;
use App\Models\Notification;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamTimetableController extends Controller
{
    public function index(Request $request): View
    {
        $semesters = Semester::with('academicSession')->orderByDesc('id')->get();
        $selectedSemesterId = (int) ($request->query('semester_id') ?: (Semester::current()?->id ?? 0));

        $timetables = ExaminationTimetable::with(['course.department', 'semester.academicSession'])
            ->when($selectedSemesterId, fn ($q) => $q->where('semester_id', $selectedSemesterId))
            ->orderBy('exam_date')
            ->orderBy('start_time')
            ->get();

        $courses = Course::where('is_active', true)->orderBy('code')->get();

        return view('admin.exams.index', compact('timetables', 'semesters', 'courses', 'selectedSemesterId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'exam_date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'],
            'venue' => ['required', 'string', 'max:150'],
            'invigilator' => ['nullable', 'string', 'max:150'],
            'instructions' => ['nullable', 'string', 'max:500'],
        ]);

        $semester = Semester::findOrFail($validated['semester_id']);

        $exam = ExaminationTimetable::updateOrCreate([
            'course_id' => $validated['course_id'],
            'semester_id' => $semester->id,
        ], [
            'academic_session_id' => $semester->academic_session_id,
            'exam_date' => $validated['exam_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'venue' => $validated['venue'],
            'invigilator' => $validated['invigilator'] ?? null,
            'instructions' => $validated['instructions'] ?? null,
        ]);

        $this->notifyRegisteredStudents($exam);

        return back()->with('success', 'Examination schedule saved and registered students notified.');
    }

    public function update(Request $request, ExaminationTimetable $exam): RedirectResponse
    {
        $validated = $request->validate([
            'exam_date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'],
            'venue' => ['required', 'string', 'max:150'],
            'invigilator' => ['nullable', 'string', 'max:150'],
            'instructions' => ['nullable', 'string', 'max:500'],
        ]);

        $exam->update($validated);
        $this->notifyRegisteredStudents($exam, true);

        return back()->with('success', 'Examination schedule updated and registered students notified.');
    }

    public function destroy(ExaminationTimetable $exam): RedirectResponse
    {
        $exam->delete();

        return back()->with('success', 'Examination schedule deleted.');
    }

    protected function notifyRegisteredStudents(ExaminationTimetable $exam, bool $isUpdate = false): void
    {
        $exam->load('course');
        $registrations = CourseRegistration::with('student')
            ->where('course_id', $exam->course_id)
            ->where('semester_id', $exam->semester_id)
            ->where('status', CourseRegistration::STATUS_REGISTERED)
            ->get();

        $prefix = $isUpdate ? 'Exam Schedule Updated' : 'Exam Schedule Published';
        $courseCode = $exam->course?->code ?? 'Course';

        foreach ($registrations as $reg) {
            if ($reg->student?->user_id) {
                Notification::sendToUser(
                    $reg->student->user_id,
                    "{$prefix}: {$courseCode}",
                    "{$courseCode} exam is scheduled on {$exam->exam_date->format('M d, Y')} ({$exam->start_time} - {$exam->end_time}) at {$exam->venue}.",
                    'exam',
                    route('student.timetable')
                );
            }
        }
    }
}
