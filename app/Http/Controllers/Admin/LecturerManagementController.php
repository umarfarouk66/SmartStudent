<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Lecturer;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class LecturerManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $departmentId = $request->query('department_id');

        $lecturers = Lecturer::with(['user', 'department'])
            ->withCount('courseAssignments')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('staff_id', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($departmentId, fn ($q) => $q->where('department_id', $departmentId))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();

        return view('admin.lecturers.index', compact('lecturers', 'departments', 'search', 'departmentId'));
    }

    public function create(): View
    {
        $departments = Department::orderBy('name')->get();

        return view('admin.lecturers.form', [
            'lecturer' => null,
            'departments' => $departments,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:30'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', Password::min(8)],
            'staff_id' => ['required', 'string', 'max:50', 'unique:lecturers,staff_id'],
            'department_id' => ['required', 'exists:departments,id'],
            'specialization' => ['nullable', 'string', 'max:150'],
            'office_location' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $lecturerRole = Role::where('name', Role::LECTURER)->firstOrFail();

        DB::transaction(function () use ($validated, $lecturerRole) {
            $user = User::create([
                'role_id' => $lecturerRole->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'is_active' => $validated['status'] === 'active',
                'password' => Hash::make($validated['password']),
            ]);

            Lecturer::create([
                'user_id' => $user->id,
                'staff_id' => strtoupper(trim($validated['staff_id'])),
                'department_id' => $validated['department_id'],
                'title' => $validated['title'] ?? null,
                'specialization' => $validated['specialization'] ?? null,
                'office_location' => $validated['office_location'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()->route('admin.lecturers.index')->with('success', 'Lecturer account created successfully.');
    }

    public function edit(Lecturer $lecturer): View
    {
        $lecturer->load('user');
        $departments = Department::orderBy('name')->get();

        return view('admin.lecturers.form', compact('lecturer', 'departments'));
    }

    public function update(Request $request, Lecturer $lecturer): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:30'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($lecturer->user_id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', Password::min(8)],
            'staff_id' => ['required', 'string', 'max:50', Rule::unique('lecturers', 'staff_id')->ignore($lecturer->id)],
            'department_id' => ['required', 'exists:departments,id'],
            'specialization' => ['nullable', 'string', 'max:150'],
            'office_location' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        DB::transaction(function () use ($validated, $lecturer) {
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'is_active' => $validated['status'] === 'active',
            ];
            if (! empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }
            $lecturer->user->update($userData);

            $lecturer->update([
                'staff_id' => strtoupper(trim($validated['staff_id'])),
                'department_id' => $validated['department_id'],
                'title' => $validated['title'] ?? null,
                'specialization' => $validated['specialization'] ?? null,
                'office_location' => $validated['office_location'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()->route('admin.lecturers.index')->with('success', 'Lecturer updated successfully.');
    }

    public function toggleStatus(Lecturer $lecturer): RedirectResponse
    {
        $newActive = ! $lecturer->user->is_active;
        $lecturer->user->update(['is_active' => $newActive]);
        $lecturer->update(['status' => $newActive ? 'active' : 'inactive']);

        return back()->with('success', 'Lecturer account '.($newActive ? 'activated' : 'deactivated').'.');
    }

    public function destroy(Lecturer $lecturer): RedirectResponse
    {
        $user = $lecturer->user;
        $lecturer->delete();
        $user?->delete();

        return redirect()->route('admin.lecturers.index')->with('success', 'Lecturer deleted.');
    }
}
