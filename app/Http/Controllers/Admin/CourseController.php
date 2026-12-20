<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseAssignment;
use App\Models\Department;
use App\Models\Lecturer;
use App\Models\Level;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $departmentId = $request->query('department_id');
        $levelId = $request->query('level_id');
        $currentSemester = Semester::current();

        $courses = Course::with([
            'department',
            'level',
            'courseAssignments' => fn ($q) => $currentSemester ? $q->where('semester_id', $currentSemester->id)->with('lecturer.user') : $q->with('lecturer.user'),
        ])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('code', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%");
                });
            })
            ->when($departmentId, fn ($q) => $q->where('department_id', $departmentId))
            ->when($levelId, fn ($q) => $q->where('level_id', $levelId))
            ->orderBy('code')
            ->paginate(15)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();
        $levels = Level::orderBy('sort_order')->get();
        $lecturers = Lecturer::with('user')->where('status', 'active')->get();
        $semesters = Semester::with('academicSession')->orderByDesc('id')->get();

        return view('admin.courses.index', compact(
            'courses',
            'departments',
            'levels',
            'lecturers',
            'semesters',
            'currentSemester',
            'search',
            'departmentId',
            'levelId'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:courses,code'],
            'title' => ['required', 'string', 'max:180'],
            'department_id' => ['required', 'exists:departments,id'],
            'level_id' => ['required', 'exists:levels,id'],
            'semester_number' => ['required', 'integer', Rule::in([1, 2])],
            'credit_units' => ['required', 'integer', 'min:1', 'max:10'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_elective' => ['nullable', 'boolean'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_elective'] = $request->boolean('is_elective');
        $validated['is_active'] = true;

        Course::create($validated);

        return back()->with('success', "Course {$validated['code']} created successfully.");
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('courses', 'code')->ignore($course->id)],
            'title' => ['required', 'string', 'max:180'],
            'department_id' => ['required', 'exists:departments,id'],
            'level_id' => ['required', 'exists:levels,id'],
            'semester_number' => ['required', 'integer', Rule::in([1, 2])],
            'credit_units' => ['required', 'integer', 'min:1', 'max:10'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_elective' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_elective'] = $request->boolean('is_elective');
        $validated['is_active'] = $request->boolean('is_active', true);

        $course->update($validated);

        return back()->with('success', "Course {$course->code} updated.");
    }

    public function toggleStatus(Course $course): RedirectResponse
    {
        $course->update(['is_active' => ! $course->is_active]);

        return back()->with('success', "Course {$course->code} ".($course->is_active ? 'activated' : 'deactivated').'.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->courseRegistrations()->exists() || $course->results()->exists()) {
            return back()->withErrors(['course' => 'Cannot delete a course that already has student registrations or results. Deactivate it instead.']);
        }
        $course->delete();

        return back()->with('success', 'Course deleted.');
    }

    public function assignLecturer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'lecturer_id' => ['required', 'exists:lecturers,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
        ]);

        $semester = Semester::findOrFail($validated['semester_id']);

        CourseAssignment::updateOrCreate([
            'course_id' => $validated['course_id'],
            'lecturer_id' => $validated['lecturer_id'],
            'semester_id' => $semester->id,
        ], [
            'academic_session_id' => $semester->academic_session_id,
            'is_coordinator' => true,
        ]);

        return back()->with('success', 'Lecturer assigned to course successfully.');
    }

    public function unassignLecturer(CourseAssignment $assignment): RedirectResponse
    {
        $assignment->delete();

        return back()->with('success', 'Lecturer assignment removed.');
    }
}
