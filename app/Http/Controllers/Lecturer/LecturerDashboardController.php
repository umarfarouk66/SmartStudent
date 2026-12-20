<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\CourseAssignment;
use App\Models\CourseMaterial;
use App\Models\CourseRegistration;
use App\Models\Lecturer;
use App\Models\Notification;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class LecturerDashboardController extends Controller
{
    protected function currentLecturer(): Lecturer
    {
        return Auth::user()->lecturer()->with(['user', 'department.faculty'])->firstOrFail();
    }

    public function dashboard(): View
    {
        $lecturer = $this->currentLecturer();
        $currentSemester = Semester::current();

        $assignedCourseIds = $lecturer->courseAssignments()
            ->when($currentSemester, fn ($q) => $q->where('semester_id', $currentSemester->id))
            ->pluck('course_id');

        $assignedCourses = Course::with(['department', 'level'])
            ->whereIn('id', $assignedCourseIds)
            ->withCount(['courseRegistrations as enrolled_count' => function ($q) use ($currentSemester) {
                $q->where('status', CourseRegistration::STATUS_REGISTERED);
                if ($currentSemester) {
                    $q->where('semester_id', $currentSemester->id);
                }
            }])
            ->get();

        $pendingSubmissionsCount = AssignmentSubmission::whereHas('assignment', function ($q) use ($assignedCourseIds, $lecturer) {
            $q->whereIn('course_id', $assignedCourseIds)->where('lecturer_id', $lecturer->id);
        })->where('status', '!=', AssignmentSubmission::STATUS_GRADED)->count();

        $announcements = Announcement::with(['author', 'course'])
            ->where(function ($q) use ($assignedCourseIds) {
                $q->whereIn('target_role', ['all', 'lecturer'])
                    ->orWhereIn('course_id', $assignedCourseIds);
            })
            ->latest('published_at')
            ->take(5)
            ->get();

        $totalStudents = $assignedCourses->sum('enrolled_count');

        return view('lecturer.dashboard', compact(
            'lecturer',
            'currentSemester',
            'assignedCourses',
            'pendingSubmissionsCount',
            'totalStudents',
            'announcements'
        ));
    }

    public function courses(): View
    {
        $lecturer = $this->currentLecturer();
        $currentSemester = Semester::current();

        $assignments = CourseAssignment::with([
            'course.department',
            'course.level',
            'semester.academicSession',
        ])
            ->where('lecturer_id', $lecturer->id)
            ->orderByDesc('semester_id')
            ->get();

        $enrolledCounts = [];
        foreach ($assignments as $ca) {
            $enrolledCounts[$ca->id] = CourseRegistration::where('course_id', $ca->course_id)
                ->where('semester_id', $ca->semester_id)
                ->where('status', CourseRegistration::STATUS_REGISTERED)
                ->count();
        }

        return view('lecturer.courses.index', compact('lecturer', 'assignments', 'enrolledCounts', 'currentSemester'));
    }

    public function courseStudents(Course $course): View
    {
        $lecturer = $this->currentLecturer();
        abort_unless($lecturer->teachesCourse($course->id), 403, 'You are not assigned to this course.');

        $currentSemester = Semester::current();
        $registrations = CourseRegistration::with(['student.user', 'student.department', 'student.level'])
            ->where('course_id', $course->id)
            ->when($currentSemester, fn ($q) => $q->where('semester_id', $currentSemester->id))
            ->where('status', CourseRegistration::STATUS_REGISTERED)
            ->get();

        return view('lecturer.courses.students', compact('course', 'registrations', 'currentSemester'));
    }

    public function materials(): View
    {
        $lecturer = $this->currentLecturer();
        $currentSemester = Semester::current();

        $courses = Course::whereIn('id', $lecturer->courseAssignments()->pluck('course_id'))
            ->orderBy('code')
            ->get();

        $materials = CourseMaterial::with(['course', 'semester'])
            ->where('lecturer_id', $lecturer->id)
            ->latest()
            ->paginate(15);

        return view('lecturer.materials.index', compact('courses', 'materials', 'currentSemester'));
    }

    public function storeMaterial(Request $request): RedirectResponse
    {
        $lecturer = $this->currentLecturer();
        $currentSemester = Semester::current();

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:1000'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,ppt,pptx,txt,zip', 'max:10240'],
        ]);

        abort_unless($lecturer->teachesCourse((int) $validated['course_id']), 403, 'You are not assigned to this course.');

        $file = $request->file('file');
        $path = $file->store('course-materials', 'local');

        CourseMaterial::create([
            'course_id' => $validated['course_id'],
            'lecturer_id' => $lecturer->id,
            'academic_session_id' => $currentSemester?->academic_session_id,
            'semester_id' => $currentSemester?->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getClientMimeType(),
        ]);

        return back()->with('success', 'Course material uploaded successfully.');
    }

    public function deleteMaterial(CourseMaterial $material): RedirectResponse
    {
        $lecturer = $this->currentLecturer();
        abort_unless($material->lecturer_id === $lecturer->id, 403, 'Unauthorized.');

        if ($material->file_path && Storage::disk('local')->exists($material->file_path)) {
            Storage::disk('local')->delete($material->file_path);
        }
        $material->delete();

        return back()->with('success', 'Course material deleted.');
    }

    public function announcements(): View
    {
        $lecturer = $this->currentLecturer();
        $assignedCourseIds = $lecturer->courseAssignments()->pluck('course_id');

        $courses = Course::whereIn('id', $assignedCourseIds)->orderBy('code')->get();
        $announcements = Announcement::with(['course', 'author'])
            ->where('user_id', Auth::id())
            ->orWhereIn('target_role', ['all', 'lecturer'])
            ->latest('published_at')
            ->paginate(15);

        return view('lecturer.announcements.index', compact('courses', 'announcements'));
    }

    public function storeAnnouncement(Request $request): RedirectResponse
    {
        $lecturer = $this->currentLecturer();

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string', 'max:3000'],
        ]);

        abort_unless($lecturer->teachesCourse((int) $validated['course_id']), 403, 'You can only announce to your assigned courses.');

        $course = Course::findOrFail($validated['course_id']);
        $currentSemester = Semester::current();

        $announcement = Announcement::create([
            'user_id' => Auth::id(),
            'course_id' => $course->id,
            'target_role' => 'course',
            'title' => $validated['title'],
            'content' => $validated['content'],
            'published_at' => now(),
        ]);

        $registrations = CourseRegistration::with('student')
            ->where('course_id', $course->id)
            ->when($currentSemester, fn ($q) => $q->where('semester_id', $currentSemester->id))
            ->where('status', CourseRegistration::STATUS_REGISTERED)
            ->get();

        foreach ($registrations as $reg) {
            if ($reg->student?->user_id) {
                Notification::sendToUser(
                    $reg->student->user_id,
                    "{$course->code}: {$announcement->title}",
                    str($announcement->content)->limit(160)->toString(),
                    'announcement',
                    route('student.courses')
                );
            }
        }

        return back()->with('success', 'Course announcement posted and enrolled students notified.');
    }

    public function profile(): View
    {
        $lecturer = $this->currentLecturer();

        return view('lecturer.profile', compact('lecturer'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $lecturer = $this->currentLecturer();

        $validated = $request->validate([
            'phone' => ['nullable', 'string', 'max:30'],
            'specialization' => ['nullable', 'string', 'max:150'],
            'office_location' => ['nullable', 'string', 'max:100'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $userData = ['phone' => $validated['phone'] ?? null];
        if ($request->hasFile('avatar')) {
            if ($lecturer->user->avatar && Storage::disk('public')->exists($lecturer->user->avatar)) {
                Storage::disk('public')->delete($lecturer->user->avatar);
            }
            $userData['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $lecturer->user->update($userData);
        $lecturer->update([
            'specialization' => $validated['specialization'] ?? null,
            'office_location' => $validated['office_location'] ?? null,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        Auth::user()->update(['password' => Hash::make($validated['password'])]);

        return back()->with('success', 'Password changed successfully.');
    }
}
