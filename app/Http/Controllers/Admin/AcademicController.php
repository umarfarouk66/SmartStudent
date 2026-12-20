<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\Level;
use App\Models\Programme;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AcademicController extends Controller
{
    public function departments(): View
    {
        $faculties = Faculty::withCount('departments')->orderBy('name')->get();
        $departments = Department::with('faculty')
            ->withCount(['programmes', 'students', 'lecturers', 'courses'])
            ->orderBy('name')
            ->get();
        $programmes = Programme::with('department')->withCount('students')->orderBy('name')->get();
        $levels = Level::withCount(['students', 'courses'])->orderBy('sort_order')->get();

        return view('admin.departments.index', compact('faculties', 'departments', 'programmes', 'levels'));
    }

    public function storeFaculty(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:faculties,name'],
            'code' => ['required', 'string', 'max:20', 'unique:faculties,code'],
            'description' => ['nullable', 'string'],
        ]);
        $validated['code'] = strtoupper($validated['code']);
        Faculty::create($validated);

        return back()->with('success', 'Faculty created successfully.');
    }

    public function destroyFaculty(Faculty $faculty): RedirectResponse
    {
        $faculty->delete();

        return back()->with('success', 'Faculty deleted.');
    }

    public function storeDepartment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'faculty_id' => ['required', 'exists:faculties,id'],
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:20', 'unique:departments,code'],
            'description' => ['nullable', 'string'],
        ]);
        $validated['code'] = strtoupper($validated['code']);
        Department::create($validated);

        return back()->with('success', 'Department created successfully.');
    }

    public function updateDepartment(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'faculty_id' => ['required', 'exists:faculties,id'],
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:20', Rule::unique('departments', 'code')->ignore($department->id)],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $validated['code'] = strtoupper($validated['code']);
        $validated['is_active'] = $request->boolean('is_active', true);
        $department->update($validated);

        return back()->with('success', 'Department updated.');
    }

    public function destroyDepartment(Department $department): RedirectResponse
    {
        if ($department->students()->exists() || $department->courses()->exists()) {
            return back()->withErrors(['department' => 'Cannot delete department with linked students or courses.']);
        }
        $department->delete();

        return back()->with('success', 'Department deleted.');
    }

    public function storeProgramme(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:20', 'unique:programmes,code'],
            'degree_type' => ['required', 'string', 'max:50'],
            'duration_years' => ['required', 'integer', 'min:1', 'max:8'],
        ]);
        $validated['code'] = strtoupper($validated['code']);
        Programme::create($validated);

        return back()->with('success', 'Academic programme created.');
    }

    public function destroyProgramme(Programme $programme): RedirectResponse
    {
        if ($programme->students()->exists()) {
            return back()->withErrors(['programme' => 'Cannot delete programme with enrolled students.']);
        }
        $programme->delete();

        return back()->with('success', 'Programme deleted.');
    }

    public function storeLevel(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'code' => ['required', 'string', 'max:20', 'unique:levels,code'],
            'sort_order' => ['required', 'integer', 'min:1', 'max:20'],
        ]);
        Level::create($validated);

        return back()->with('success', 'Academic level created.');
    }

    public function destroyLevel(Level $level): RedirectResponse
    {
        if ($level->students()->exists() || $level->courses()->exists()) {
            return back()->withErrors(['level' => 'Cannot delete level with linked students or courses.']);
        }
        $level->delete();

        return back()->with('success', 'Level deleted.');
    }

    public function sessions(): View
    {
        $sessions = AcademicSession::with(['semesters' => fn ($q) => $q->orderBy('semester_number')])
            ->orderByDesc('name')
            ->get();

        return view('admin.sessions.index', compact('sessions'));
    }

    public function storeSession(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:30', 'unique:academic_sessions,name'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        DB::transaction(function () use ($validated) {
            $session = AcademicSession::create([
                'name' => $validated['name'],
                'start_date' => $validated['start_date'] ?? null,
                'end_date' => $validated['end_date'] ?? null,
                'is_current' => false,
                'is_active' => true,
            ]);

            Semester::create([
                'academic_session_id' => $session->id,
                'name' => 'First Semester',
                'semester_number' => 1,
                'registration_open' => false,
                'is_current' => false,
            ]);

            Semester::create([
                'academic_session_id' => $session->id,
                'name' => 'Second Semester',
                'semester_number' => 2,
                'registration_open' => false,
                'is_current' => false,
            ]);
        });

        return back()->with('success', 'Academic session and semesters created.');
    }

    public function setCurrentSemester(Semester $semester): RedirectResponse
    {
        DB::transaction(function () use ($semester) {
            AcademicSession::query()->update(['is_current' => false]);
            Semester::query()->update(['is_current' => false]);

            $semester->academicSession->update(['is_current' => true]);
            $semester->update(['is_current' => true]);
        });

        return back()->with('success', "Active semester switched to {$semester->academicSession->name} - {$semester->name}.");
    }

    public function toggleRegistration(Request $request, Semester $semester): RedirectResponse
    {
        $request->validate([
            'registration_deadline' => ['nullable', 'date'],
        ]);

        $newState = ! $semester->registration_open;
        $semester->update([
            'registration_open' => $newState,
            'registration_deadline' => $request->input('registration_deadline', $semester->registration_deadline),
        ]);

        return back()->with('success', 'Course registration '.($newState ? 'opened' : 'closed')." for {$semester->name}.");
    }
}
