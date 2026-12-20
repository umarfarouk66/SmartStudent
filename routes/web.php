<?php

use App\Http\Controllers\Admin\AcademicController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\ExamTimetableController as AdminExamController;
use App\Http\Controllers\Admin\LecturerManagementController;
use App\Http\Controllers\Admin\ResultController as AdminResultController;
use App\Http\Controllers\Admin\StudentManagementController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\FileDownloadController;
use App\Http\Controllers\Lecturer\LecturerCourseworkController;
use App\Http\Controllers\Lecturer\LecturerDashboardController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Student\StudentDashboardController;
use Illuminate\Support\Facades\Route;

// Public Website Pages
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/features', [PublicController::class, 'features'])->name('features');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'submitContact'])->name('contact.submit');

// Authentication, Student Self-Registration & Password Reset
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Secure File Downloads (Authorized per role & course relationship)
Route::middleware('auth')->prefix('files')->name('files.')->group(function () {
    Route::get('/materials/{material}', [FileDownloadController::class, 'material'])->name('material');
    Route::get('/assignments/{assignment}', [FileDownloadController::class, 'assignmentAttachment'])->name('assignment');
    Route::get('/submissions/{submission}', [FileDownloadController::class, 'submission'])->name('submission');
});

// Administrator Portal
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports');
    Route::get('/reports/export', [AdminDashboardController::class, 'exportReport'])->name('reports.export');
    Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminDashboardController::class, 'updateSettings'])->name('settings.update');
    Route::get('/settings/backup', [AdminDashboardController::class, 'downloadBackup'])->name('settings.backup');

    // Students
    Route::resource('students', StudentManagementController::class);
    Route::post('/students/{student}/toggle-status', [StudentManagementController::class, 'toggleStatus'])->name('students.toggle');

    // Lecturers
    Route::resource('lecturers', LecturerManagementController::class)->except(['show']);
    Route::post('/lecturers/{lecturer}/toggle-status', [LecturerManagementController::class, 'toggleStatus'])->name('lecturers.toggle');

    // Academic Structure (Faculties, Departments, Programmes, Levels, Sessions, Semesters)
    Route::get('/departments', [AcademicController::class, 'departments'])->name('departments.index');
    Route::post('/faculties', [AcademicController::class, 'storeFaculty'])->name('faculties.store');
    Route::delete('/faculties/{faculty}', [AcademicController::class, 'destroyFaculty'])->name('faculties.destroy');
    Route::post('/departments', [AcademicController::class, 'storeDepartment'])->name('departments.store');
    Route::put('/departments/{department}', [AcademicController::class, 'updateDepartment'])->name('departments.update');
    Route::delete('/departments/{department}', [AcademicController::class, 'destroyDepartment'])->name('departments.destroy');
    Route::post('/programmes', [AcademicController::class, 'storeProgramme'])->name('programmes.store');
    Route::delete('/programmes/{programme}', [AcademicController::class, 'destroyProgramme'])->name('programmes.destroy');
    Route::post('/levels', [AcademicController::class, 'storeLevel'])->name('levels.store');
    Route::delete('/levels/{level}', [AcademicController::class, 'destroyLevel'])->name('levels.destroy');

    Route::get('/sessions', [AcademicController::class, 'sessions'])->name('sessions.index');
    Route::post('/sessions', [AcademicController::class, 'storeSession'])->name('sessions.store');
    Route::post('/semesters/{semester}/set-current', [AcademicController::class, 'setCurrentSemester'])->name('semesters.set-current');
    Route::post('/semesters/{semester}/toggle-registration', [AcademicController::class, 'toggleRegistration'])->name('semesters.toggle-registration');

    // Courses & Lecturer Assignments
    Route::get('/courses', [AdminCourseController::class, 'index'])->name('courses.index');
    Route::post('/courses', [AdminCourseController::class, 'store'])->name('courses.store');
    Route::put('/courses/{course}', [AdminCourseController::class, 'update'])->name('courses.update');
    Route::post('/courses/{course}/toggle', [AdminCourseController::class, 'toggleStatus'])->name('courses.toggle');
    Route::delete('/courses/{course}', [AdminCourseController::class, 'destroy'])->name('courses.destroy');
    Route::post('/courses/assign-lecturer', [AdminCourseController::class, 'assignLecturer'])->name('courses.assign-lecturer');
    Route::delete('/course-assignments/{assignment}', [AdminCourseController::class, 'unassignLecturer'])->name('courses.unassign-lecturer');

    // Results Management
    Route::get('/results', [AdminResultController::class, 'index'])->name('results.index');
    Route::post('/results', [AdminResultController::class, 'store'])->name('results.store');
    Route::post('/results/publish-bulk', [AdminResultController::class, 'publishBulk'])->name('results.publish-bulk');
    Route::post('/results/{result}/toggle-publish', [AdminResultController::class, 'togglePublish'])->name('results.toggle-publish');

    // Examination Timetable
    Route::get('/exams', [AdminExamController::class, 'index'])->name('exams.index');
    Route::post('/exams', [AdminExamController::class, 'store'])->name('exams.store');
    Route::put('/exams/{exam}', [AdminExamController::class, 'update'])->name('exams.update');
    Route::delete('/exams/{exam}', [AdminExamController::class, 'destroy'])->name('exams.destroy');

    // Announcements
    Route::get('/announcements', [AdminAnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [AdminAnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('/announcements/{announcement}', [AdminAnnouncementController::class, 'destroy'])->name('announcements.destroy');
});

// Lecturer Portal
Route::middleware(['auth', 'role:lecturer'])->prefix('lecturer')->name('lecturer.')->group(function () {
    Route::get('/dashboard', [LecturerDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/courses', [LecturerDashboardController::class, 'courses'])->name('courses');
    Route::get('/courses/{course}/students', [LecturerDashboardController::class, 'courseStudents'])->name('courses.students');

    Route::get('/materials', [LecturerDashboardController::class, 'materials'])->name('materials');
    Route::post('/materials', [LecturerDashboardController::class, 'storeMaterial'])->name('materials.store');
    Route::delete('/materials/{material}', [LecturerDashboardController::class, 'deleteMaterial'])->name('materials.destroy');

    Route::get('/assignments', [LecturerCourseworkController::class, 'assignments'])->name('assignments');
    Route::post('/assignments', [LecturerCourseworkController::class, 'storeAssignment'])->name('assignments.store');
    Route::delete('/assignments/{assignment}', [LecturerCourseworkController::class, 'deleteAssignment'])->name('assignments.destroy');

    Route::get('/submissions', [LecturerCourseworkController::class, 'submissions'])->name('submissions');
    Route::post('/submissions/{submission}/grade', [LecturerCourseworkController::class, 'gradeSubmission'])->name('submissions.grade');

    Route::get('/results', [LecturerCourseworkController::class, 'results'])->name('results');
    Route::post('/results', [LecturerCourseworkController::class, 'saveResults'])->name('results.save');

    Route::get('/attendance', [LecturerCourseworkController::class, 'attendance'])->name('attendance');
    Route::post('/attendance', [LecturerCourseworkController::class, 'saveAttendance'])->name('attendance.save');

    Route::get('/announcements', [LecturerDashboardController::class, 'announcements'])->name('announcements');
    Route::post('/announcements', [LecturerDashboardController::class, 'storeAnnouncement'])->name('announcements.store');

    Route::get('/profile', [LecturerDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [LecturerDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [LecturerDashboardController::class, 'updatePassword'])->name('profile.password');
});

// Student Portal
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [StudentDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [StudentDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [StudentDashboardController::class, 'updatePassword'])->name('profile.password');

    Route::get('/registration', [StudentDashboardController::class, 'registration'])->name('registration');
    Route::post('/registration', [StudentDashboardController::class, 'registerCourses'])->name('registration.store');
    Route::delete('/registration/{registration}', [StudentDashboardController::class, 'dropCourse'])->name('registration.drop');
    Route::get('/registration/slip', [StudentDashboardController::class, 'registrationSlip'])->name('registration.slip');

    Route::get('/courses', [StudentDashboardController::class, 'courses'])->name('courses');
    Route::get('/results', [StudentDashboardController::class, 'results'])->name('results');
    Route::get('/results/slip', [StudentDashboardController::class, 'resultSlip'])->name('results.slip');
    Route::get('/timetable', [StudentDashboardController::class, 'timetable'])->name('timetable');

    Route::get('/assignments', [StudentDashboardController::class, 'assignments'])->name('assignments');
    Route::post('/assignments/{assignment}/submit', [StudentDashboardController::class, 'submitAssignment'])->name('assignments.submit');

    Route::get('/attendance', [StudentDashboardController::class, 'attendance'])->name('attendance');
    Route::get('/notifications', [StudentDashboardController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{notification}/read', [StudentDashboardController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [StudentDashboardController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
});
