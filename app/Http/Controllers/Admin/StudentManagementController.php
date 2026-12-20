<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Department;
use App\Models\Level;
use App\Models\Programme;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class StudentManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $departmentId = $request->query('department_id');
        $levelId = $request->query('level_id');

        $students = Student::with(['user', 'department', 'programme', 'level'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('matric_number', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($departmentId, fn ($q) => $q->where('department_id', $departmentId))
            ->when($levelId, fn ($q) => $q->where('level_id', $levelId))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();
        $levels = Level::orderBy('sort_order')->get();

        return view('admin.students.index', compact('students', 'departments', 'levels', 'search', 'departmentId', 'levelId'));
    }

    public function create(): View
    {
        $departments = Department::orderBy('name')->get();
        $programmes = Programme::with('department')->orderBy('name')->get();
        $levels = Level::orderBy('sort_order')->get();
        $sessions = AcademicSession::orderByDesc('name')->get();

        return view('admin.students.form', [
            'student' => null,
            'departments' => $departments,
            'programmes' => $programmes,
            'levels' => $levels,
            'sessions' => $sessions,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', Password::min(8)],
            'matric_number' => ['required', 'string', 'max:50', 'unique:students,matric_number'],
            'department_id' => ['required', 'exists:departments,id'],
            'programme_id' => ['required', 'exists:programmes,id'],
            'level_id' => ['required', 'exists:levels,id'],
            'admission_session_id' => ['nullable', 'exists:academic_sessions,id'],
            'gender' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['active', 'inactive', 'suspended', 'graduated'])],
        ]);

        $studentRole = Role::where('name', Role::STUDENT)->firstOrFail();

        DB::transaction(function () use ($validated, $studentRole) {
            $user = User::create([
                'role_id' => $studentRole->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'is_active' => $validated['status'] === 'active',
                'password' => Hash::make($validated['password']),
            ]);

            Student::create([
                'user_id' => $user->id,
                'matric_number' => strtoupper(trim($validated['matric_number'])),
                'department_id' => $validated['department_id'],
                'programme_id' => $validated['programme_id'],
                'level_id' => $validated['level_id'],
                'admission_session_id' => $validated['admission_session_id'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'address' => $validated['address'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()->route('admin.students.index')->with('success', 'Student account created successfully.');
    }

    public function show(Student $student): View
    {
        $student->load([
            'user',
            'department.faculty',
            'programme',
            'level',
            'admissionSession',
            'courseRegistrations.course',
            'courseRegistrations.semester.academicSession',
            'results.course',
        ]);

        $cgpa = $student->calculateCgpa();

        return view('admin.students.show', compact('student', 'cgpa'));
    }

    public function edit(Student $student): View
    {
        $student->load('user');
        $departments = Department::orderBy('name')->get();
        $programmes = Programme::with('department')->orderBy('name')->get();
        $levels = Level::orderBy('sort_order')->get();
        $sessions = AcademicSession::orderByDesc('name')->get();

        return view('admin.students.form', compact('student', 'departments', 'programmes', 'levels', 'sessions'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($student->user_id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', Password::min(8)],
            'matric_number' => ['required', 'string', 'max:50', Rule::unique('students', 'matric_number')->ignore($student->id)],
            'department_id' => ['required', 'exists:departments,id'],
            'programme_id' => ['required', 'exists:programmes,id'],
            'level_id' => ['required', 'exists:levels,id'],
            'admission_session_id' => ['nullable', 'exists:academic_sessions,id'],
            'gender' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['active', 'inactive', 'suspended', 'graduated'])],
        ]);

        DB::transaction(function () use ($validated, $student) {
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'is_active' => $validated['status'] === 'active',
            ];
            if (! empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }
            $student->user->update($userData);

            $student->update([
                'matric_number' => strtoupper(trim($validated['matric_number'])),
                'department_id' => $validated['department_id'],
                'programme_id' => $validated['programme_id'],
                'level_id' => $validated['level_id'],
                'admission_session_id' => $validated['admission_session_id'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'address' => $validated['address'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()->route('admin.students.index')->with('success', 'Student record updated successfully.');
    }

    public function toggleStatus(Student $student): RedirectResponse
    {
        $newActive = ! $student->user->is_active;
        $student->user->update(['is_active' => $newActive]);
        $student->update(['status' => $newActive ? 'active' : 'inactive']);

        return back()->with('success', 'Student account '.($newActive ? 'activated' : 'deactivated').'.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $user = $student->user;
        $student->delete();
        $user?->delete();

        return redirect()->route('admin.students.index')->with('success', 'Student record deleted.');
    }
}
