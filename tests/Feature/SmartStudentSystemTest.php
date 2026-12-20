<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\CourseAssignment;
use App\Models\CourseRegistration;
use App\Models\Department;
use App\Models\Lecturer;
use App\Models\Level;
use App\Models\Notification;
use App\Models\Programme;
use App\Models\Result;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SmartStudentSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_and_contact_form_work(): void
    {
        $this->get('/')->assertOk()->assertSee('SmartStudent');
        $this->get('/about')->assertOk()->assertSee('About SmartStudent');
        $this->get('/features')->assertOk()->assertSee('Complete Academic Management Modules');
        $this->get('/contact')->assertOk()->assertSee('Contact Administration');

        $this->post('/contact', [
            'name' => 'Prospective Applicant',
            'email' => 'applicant@example.com',
            'subject' => 'Admission Inquiry',
            'message' => 'Hello, I would like information on semester registration.',
        ])->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'title' => 'Contact Inquiry: Admission Inquiry',
        ]);
    }

    public function test_authentication_and_role_based_access_control(): void
    {
        $admin = User::where('email', 'admin@smartstudent.edu')->firstOrFail();
        $lecturer = User::where('email', 'lecturer@smartstudent.edu')->firstOrFail();
        $student = User::where('email', 'student@smartstudent.edu')->firstOrFail();

        // Invalid login fails
        $this->post('/login', ['email' => 'student@smartstudent.edu', 'password' => 'wrong'])
            ->assertSessionHasErrors('email');

        // Student login redirects to student dashboard & blocks admin/lecturer portals
        $this->post('/login', ['email' => 'student@smartstudent.edu', 'password' => 'Student@123'])
            ->assertRedirect(route('student.dashboard'));

        $this->actingAs($student)->get('/student/dashboard')->assertOk();
        $this->actingAs($student)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($student)->get('/lecturer/dashboard')->assertForbidden();

        // Lecturer login & unauthorized course isolation
        $this->actingAs($lecturer)->get('/lecturer/dashboard')->assertOk();
        $this->actingAs($lecturer)->get('/admin/dashboard')->assertForbidden();

        $unassignedCourse = Course::where('code', 'CSC 203')->firstOrFail(); // assigned to lecturer2
        $this->actingAs($lecturer)->get(route('lecturer.courses.students', $unassignedCourse))->assertForbidden();

        // Admin access
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/reports')->assertOk();
        $this->actingAs($admin)->get('/admin/settings')->assertOk();
    }

    public function test_password_reset_workflow(): void
    {
        $response = $this->post('/forgot-password', ['email' => 'student@smartstudent.edu']);
        $response->assertRedirect()->assertSessionHas('demo_reset_url');

        $resetUrl = session('demo_reset_url');
        parse_str(parse_url($resetUrl, PHP_URL_QUERY), $query);
        $pathParts = explode('/', parse_url($resetUrl, PHP_URL_PATH));
        $token = end($pathParts);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $query['email'],
            'password' => 'NewSecret@123',
            'password_confirmation' => 'NewSecret@123',
        ])->assertRedirect(route('login'));

        $this->post('/login', ['email' => 'student@smartstudent.edu', 'password' => 'NewSecret@123'])
            ->assertRedirect(route('student.dashboard'));
    }

    public function test_course_registration_rules_and_duplicate_and_credit_limits(): void
    {
        $studentUser = User::where('email', 'sadiq.abdullahi@smartstudent.edu')->firstOrFail();
        $senCourse = Course::where('code', 'SEN 201')->firstOrFail(); // 3 units (below 12 min!)
        $cscCourse = Course::where('code', 'CSC 201')->firstOrFail(); // wrong department, non-elective

        // Below minimum credit units (3 < 12) rejected
        $this->actingAs($studentUser)->post(route('student.registration.store'), [
            'course_ids' => [$senCourse->id],
        ])->assertSessionHasErrors('course_ids');

        // Ineligible department course rejected
        $this->actingAs($studentUser)->post(route('student.registration.store'), [
            'course_ids' => [$cscCourse->id],
        ])->assertSessionHasErrors('course_ids');

        // Valid registration for mainStudent adding elective CSC 211 (existing 15 + 2 = 17 units within 12..24)
        $mainStudentUser = User::where('email', 'student@smartstudent.edu')->firstOrFail();
        $elective = Course::where('code', 'CSC 211')->firstOrFail();
        $this->actingAs($mainStudentUser)->post(route('student.registration.store'), [
            'course_ids' => [$elective->id],
        ])->assertSessionHasNoErrors();

        // Duplicate registration rejected
        $this->actingAs($mainStudentUser)->post(route('student.registration.store'), [
            'course_ids' => [$elective->id],
        ])->assertSessionHasErrors('course_ids');

        // Printable slip accessible
        $this->actingAs($mainStudentUser)->get(route('student.registration.slip'))->assertOk()->assertSee('CSC 211');
    }

    public function test_result_calculation_publication_and_student_gpa(): void
    {
        $lecturerUser = User::where('email', 'lecturer@smartstudent.edu')->firstOrFail();
        $adminUser = User::where('email', 'admin@smartstudent.edu')->firstOrFail();
        $studentUser = User::where('email', 'student@smartstudent.edu')->firstOrFail();
        $student = $studentUser->student;
        $course = Course::where('code', 'CSC 205')->firstOrFail();

        // Lecturer uploads scores (25 + 52 = 77 => Grade A, GP 5.0) as submitted
        $this->actingAs($lecturerUser)->post(route('lecturer.results.save'), [
            'course_id' => $course->id,
            'action_mode' => 'submit',
            'scores' => [
                $student->id => ['ca_score' => 25, 'exam_score' => 52],
            ],
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('results', [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'total_score' => 77.0,
            'grade' => 'A',
            'grade_point' => 5.0,
            'status' => Result::STATUS_SUBMITTED,
        ]);

        // Unpublished result must NOT show on student result page
        $this->actingAs($studentUser)->get(route('student.results'))->assertOk()->assertDontSee('CSC 205');

        // Admin bulk publishes
        $semester = Semester::current();
        $this->actingAs($adminUser)->post(route('admin.results.publish-bulk'), [
            'semester_id' => $semester->id,
            'course_id' => $course->id,
        ])->assertSessionHasNoErrors();

        // Now visible to student + notification created
        $this->actingAs($studentUser)->get(route('student.results'))->assertOk()->assertSee('CSC 205');
        $this->assertDatabaseHas('notifications', [
            'user_id' => $studentUser->id,
            'type' => 'result',
        ]);
    }

    public function test_assignment_creation_submission_and_grading_flow(): void
    {
        Storage::fake('local');

        $lecturerUser = User::where('email', 'lecturer@smartstudent.edu')->firstOrFail();
        $studentUser = User::where('email', 'student@smartstudent.edu')->firstOrFail();
        $course = Course::where('code', 'CSC 205')->firstOrFail();

        $this->actingAs($lecturerUser)->post(route('lecturer.assignments.store'), [
            'course_id' => $course->id,
            'title' => 'SQL Query Optimization Task',
            'description' => 'Optimize the provided join queries and explain execution plans.',
            'max_score' => 30,
            'deadline' => now()->addDays(5)->format('Y-m-d\TH:i'),
            'attachment' => UploadedFile::fake()->create('brief.pdf', 120, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $assignment = Assignment::where('title', 'SQL Query Optimization Task')->firstOrFail();

        $this->actingAs($studentUser)->post(route('student.assignments.submit', $assignment), [
            'submission_text' => 'Attached my indexed query analysis.',
            'file' => UploadedFile::fake()->create('solution.pdf', 150, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('student_id', $studentUser->student->id)
            ->firstOrFail();

        $this->actingAs($lecturerUser)->post(route('lecturer.submissions.grade', $submission), [
            'score' => 27.5,
            'feedback' => 'Excellent indexing strategy.',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('assignment_submissions', [
            'id' => $submission->id,
            'score' => 27.5,
            'status' => AssignmentSubmission::STATUS_GRADED,
        ]);
    }

    public function test_attendance_recording_and_exam_timetable_and_notifications(): void
    {
        $lecturerUser = User::where('email', 'lecturer@smartstudent.edu')->firstOrFail();
        $adminUser = User::where('email', 'admin@smartstudent.edu')->firstOrFail();
        $studentUser = User::where('email', 'student@smartstudent.edu')->firstOrFail();
        $course = Course::where('code', 'CSC 201')->firstOrFail();
        $semester = Semester::current();

        // Attendance recording
        $today = now()->toDateString();
        $this->actingAs($lecturerUser)->post(route('lecturer.attendance.save'), [
            'course_id' => $course->id,
            'attendance_date' => $today,
            'records' => [
                $studentUser->student->id => ['status' => 'present', 'remarks' => 'On time'],
            ],
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('attendance', [
            'course_id' => $course->id,
            'student_id' => $studentUser->student->id,
            'status' => Attendance::STATUS_PRESENT,
        ]);

        // Exam timetable update notifies registered student
        $this->actingAs($adminUser)->post(route('admin.exams.store'), [
            'course_id' => $course->id,
            'semester_id' => $semester->id,
            'exam_date' => now()->addDays(25)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'venue' => 'Engineering Hall 1',
            'invigilator' => 'Dr. Amina Bello',
        ])->assertSessionHasNoErrors();

        $this->actingAs($studentUser)->get(route('student.timetable'))->assertOk()->assertSee('Engineering Hall 1');

        // Mark notifications read
        $this->actingAs($studentUser)->post(route('student.notifications.read-all'))->assertRedirect();
        $this->assertEquals(0, Notification::where('user_id', $studentUser->id)->whereNull('read_at')->count());
    }

    public function test_admin_can_create_student_and_download_reports_and_backup(): void
    {
        $admin = User::where('email', 'admin@smartstudent.edu')->firstOrFail();
        $dept = Department::where('code', 'CSC')->firstOrFail();
        $prog = Programme::where('code', 'BSC-CSC')->firstOrFail();
        $lvl = Level::where('code', '100')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.students.store'), [
            'name' => 'Aisha Lawal',
            'email' => 'aisha.lawal@smartstudent.edu',
            'matric_number' => 'SSU/2025/CSC/099',
            'department_id' => $dept->id,
            'programme_id' => $prog->id,
            'level_id' => $lvl->id,
            'status' => 'active',
            'password' => 'Student@123',
        ])->assertRedirect(route('admin.students.index'));

        $this->assertDatabaseHas('students', ['matric_number' => 'SSU/2025/CSC/099']);

        $this->actingAs($admin)->get(route('admin.reports.export', ['type' => 'enrollment']))->assertOk();
        $this->actingAs($admin)->get(route('admin.settings.backup'))->assertOk();
    }

    public function test_all_portal_pages_render_without_errors(): void
    {
        Storage::fake('local');

        $admin = User::where('email', 'admin@smartstudent.edu')->firstOrFail();
        $lecturer = User::where('email', 'lecturer@smartstudent.edu')->firstOrFail();
        $student = User::where('email', 'student@smartstudent.edu')->firstOrFail();
        $course = Course::where('code', 'CSC 201')->firstOrFail();

        // Admin pages
        $this->actingAs($admin)->get(route('admin.students.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.students.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.students.show', $student->student))->assertOk();
        $this->actingAs($admin)->get(route('admin.students.edit', $student->student))->assertOk();
        $this->actingAs($admin)->get(route('admin.lecturers.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.lecturers.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.departments.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.courses.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.sessions.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.results.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.exams.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.announcements.index'))->assertOk();

        // Lecturer pages + material upload
        $this->actingAs($lecturer)->get(route('lecturer.courses'))->assertOk();
        $this->actingAs($lecturer)->get(route('lecturer.courses.students', $course))->assertOk();
        $this->actingAs($lecturer)->get(route('lecturer.materials'))->assertOk();
        $this->actingAs($lecturer)->get(route('lecturer.assignments'))->assertOk();
        $this->actingAs($lecturer)->get(route('lecturer.submissions'))->assertOk();
        $this->actingAs($lecturer)->get(route('lecturer.results'))->assertOk();
        $this->actingAs($lecturer)->get(route('lecturer.attendance'))->assertOk();
        $this->actingAs($lecturer)->get(route('lecturer.announcements'))->assertOk();
        $this->actingAs($lecturer)->get(route('lecturer.profile'))->assertOk();

        $this->actingAs($lecturer)->post(route('lecturer.materials.store'), [
            'course_id' => $course->id,
            'title' => 'Week 1 Slides',
            'file' => UploadedFile::fake()->create('slides.pdf', 100, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        // Student pages
        $this->actingAs($student)->get(route('student.profile'))->assertOk();
        $this->actingAs($student)->get(route('student.registration'))->assertOk();
        $this->actingAs($student)->get(route('student.courses'))->assertOk()->assertSee('Week 1 Slides');
        $this->actingAs($student)->get(route('student.results'))->assertOk();
        $this->actingAs($student)->get(route('student.results.slip'))->assertOk();
        $this->actingAs($student)->get(route('student.timetable'))->assertOk();
        $this->actingAs($student)->get(route('student.assignments'))->assertOk();
        $this->actingAs($student)->get(route('student.attendance'))->assertOk();
        $this->actingAs($student)->get(route('student.notifications'))->assertOk();
    }
}
