<?php

namespace Database\Seeders;

use App\Models\AcademicSession;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\CourseAssignment;
use App\Models\CourseRegistration;
use App\Models\Department;
use App\Models\ExaminationTimetable;
use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\Level;
use App\Models\Notification;
use App\Models\Programme;
use App\Models\Result;
use App\Models\Role;
use App\Models\Semester;
use App\Models\Student;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::firstOrCreate(['name' => Role::ADMIN], [
            'display_name' => 'Administrator',
            'description' => 'Full system administration access',
        ]);
        $lecturerRole = Role::firstOrCreate(['name' => Role::LECTURER], [
            'display_name' => 'Lecturer',
            'description' => 'Course instruction, attendance, assignments, and grading access',
        ]);
        $studentRole = Role::firstOrCreate(['name' => Role::STUDENT], [
            'display_name' => 'Student',
            'description' => 'Personal academic portal for course registration, results, and coursework',
        ]);

        // 2. System Settings
        SystemSetting::setValue('institution_name', 'SmartStudent University', 'general');
        SystemSetting::setValue('institution_short_name', 'SSU', 'general');
        SystemSetting::setValue('contact_email', 'support@smartstudent.edu', 'general');
        SystemSetting::setValue('contact_phone', '+234 800 555 0199', 'general');
        SystemSetting::setValue('min_credit_units', '12', 'registration');
        SystemSetting::setValue('max_credit_units', '24', 'registration');
        SystemSetting::setValue('ca_max_score', '30', 'grading');
        SystemSetting::setValue('exam_max_score', '70', 'grading');
        SystemSetting::setValue('grading_scale', SystemSetting::defaultGradingScale(), 'grading');

        // 3. Faculties, Departments, Programmes, Levels
        $sciFaculty = Faculty::firstOrCreate(['code' => 'FSC'], [
            'name' => 'Faculty of Science & Computing',
            'description' => 'Computing, mathematical, and physical sciences.',
        ]);
        $engFaculty = Faculty::firstOrCreate(['code' => 'FENG'], [
            'name' => 'Faculty of Engineering',
            'description' => 'Electrical, computer, and systems engineering.',
        ]);

        $cscDept = Department::firstOrCreate(['code' => 'CSC'], [
            'faculty_id' => $sciFaculty->id,
            'name' => 'Computer Science',
            'description' => 'Algorithms, AI, Systems, and Software Engineering.',
        ]);
        $senDept = Department::firstOrCreate(['code' => 'SEN'], [
            'faculty_id' => $sciFaculty->id,
            'name' => 'Software Engineering',
            'description' => 'Software architecture, testing, and enterprise engineering.',
        ]);
        $eeeDept = Department::firstOrCreate(['code' => 'EEE'], [
            'faculty_id' => $engFaculty->id,
            'name' => 'Electrical & Electronics Engineering',
            'description' => 'Power systems, control, and embedded electronics.',
        ]);

        $cscProg = Programme::firstOrCreate(['code' => 'BSC-CSC'], [
            'department_id' => $cscDept->id,
            'name' => 'B.Sc. Computer Science',
            'degree_type' => 'B.Sc.',
            'duration_years' => 4,
        ]);
        $senProg = Programme::firstOrCreate(['code' => 'BSC-SEN'], [
            'department_id' => $senDept->id,
            'name' => 'B.Sc. Software Engineering',
            'degree_type' => 'B.Sc.',
            'duration_years' => 4,
        ]);
        $eeeProg = Programme::firstOrCreate(['code' => 'BENG-EEE'], [
            'department_id' => $eeeDept->id,
            'name' => 'B.Eng. Electrical Engineering',
            'degree_type' => 'B.Eng.',
            'duration_years' => 5,
        ]);

        $lvl100 = Level::firstOrCreate(['code' => '100'], ['name' => '100 Level', 'sort_order' => 1]);
        $lvl200 = Level::firstOrCreate(['code' => '200'], ['name' => '200 Level', 'sort_order' => 2]);
        $lvl300 = Level::firstOrCreate(['code' => '300'], ['name' => '300 Level', 'sort_order' => 3]);
        $lvl400 = Level::firstOrCreate(['code' => '400'], ['name' => '400 Level', 'sort_order' => 4]);

        // 4. Academic Sessions & Semesters
        $prevSession = AcademicSession::firstOrCreate(['name' => '2024/2025'], [
            'start_date' => '2024-10-01',
            'end_date' => '2025-07-31',
            'is_current' => false,
            'is_active' => true,
        ]);
        $prevSem1 = Semester::firstOrCreate(
            ['academic_session_id' => $prevSession->id, 'semester_number' => 1],
            [
                'name' => 'First Semester',
                'start_date' => '2024-10-01',
                'end_date' => '2025-02-15',
                'registration_open' => false,
                'is_current' => false,
            ]
        );
        $prevSem2 = Semester::firstOrCreate(
            ['academic_session_id' => $prevSession->id, 'semester_number' => 2],
            [
                'name' => 'Second Semester',
                'start_date' => '2025-03-01',
                'end_date' => '2025-07-31',
                'registration_open' => false,
                'is_current' => false,
            ]
        );

        $curSession = AcademicSession::firstOrCreate(['name' => '2025/2026'], [
            'start_date' => '2025-10-01',
            'end_date' => '2026-07-31',
            'is_current' => true,
            'is_active' => true,
        ]);
        $curSem1 = Semester::firstOrCreate(
            ['academic_session_id' => $curSession->id, 'semester_number' => 1],
            [
                'name' => 'First Semester',
                'start_date' => '2025-10-01',
                'end_date' => '2026-02-28',
                'registration_open' => true,
                'registration_deadline' => now()->addMonths(2)->toDateString(),
                'is_current' => true,
            ]
        );
        $curSem2 = Semester::firstOrCreate(
            ['academic_session_id' => $curSession->id, 'semester_number' => 2],
            [
                'name' => 'Second Semester',
                'start_date' => '2026-03-15',
                'end_date' => '2026-07-31',
                'registration_open' => false,
                'is_current' => false,
            ]
        );

        // 5. Users: Admin & Lecturers
        $adminUser = User::firstOrCreate(['email' => 'admin@smartstudent.edu'], [
            'role_id' => $adminRole->id,
            'name' => 'System Administrator',
            'phone' => '+234 800 100 0001',
            'is_active' => true,
            'password' => Hash::make('Admin@123'),
        ]);

        $lectUser1 = User::firstOrCreate(['email' => 'lecturer@smartstudent.edu'], [
            'role_id' => $lecturerRole->id,
            'name' => 'Amina Bello',
            'phone' => '+234 803 222 0101',
            'is_active' => true,
            'password' => Hash::make('Lecturer@123'),
        ]);
        $lecturer1 = Lecturer::firstOrCreate(['user_id' => $lectUser1->id], [
            'staff_id' => 'SSU/STF/CSC/014',
            'department_id' => $cscDept->id,
            'title' => 'Dr.',
            'specialization' => 'Database Systems & Distributed Computing',
            'office_location' => 'Block B, Room 204',
            'status' => 'active',
        ]);

        $lectUser2 = User::firstOrCreate(['email' => 'emeka.okafor@smartstudent.edu'], [
            'role_id' => $lecturerRole->id,
            'name' => 'Emeka Okafor',
            'phone' => '+234 803 222 0102',
            'is_active' => true,
            'password' => Hash::make('Lecturer@123'),
        ]);
        $lecturer2 = Lecturer::firstOrCreate(['user_id' => $lectUser2->id], [
            'staff_id' => 'SSU/STF/CSC/021',
            'department_id' => $cscDept->id,
            'title' => 'Prof.',
            'specialization' => 'Algorithms & Artificial Intelligence',
            'office_location' => 'Block B, Room 301',
            'status' => 'active',
        ]);

        // 6. Students
        $studentSeeds = [
            [
                'name' => 'Farouk Ibrahim',
                'email' => 'student@smartstudent.edu',
                'matric' => 'SSU/2024/CSC/001',
                'phone' => '+234 809 333 0101',
                'gender' => 'Male',
                'dept' => $cscDept->id,
                'prog' => $cscProg->id,
                'lvl' => $lvl200->id,
            ],
            [
                'name' => 'Zainab Musa',
                'email' => 'zainab.musa@smartstudent.edu',
                'matric' => 'SSU/2024/CSC/002',
                'phone' => '+234 809 333 0102',
                'gender' => 'Female',
                'dept' => $cscDept->id,
                'prog' => $cscProg->id,
                'lvl' => $lvl200->id,
            ],
            [
                'name' => 'Chinedu Eze',
                'email' => 'chinedu.eze@smartstudent.edu',
                'matric' => 'SSU/2024/CSC/003',
                'phone' => '+234 809 333 0103',
                'gender' => 'Male',
                'dept' => $cscDept->id,
                'prog' => $cscProg->id,
                'lvl' => $lvl200->id,
            ],
            [
                'name' => 'Tolu Adeyemi',
                'email' => 'tolu.adeyemi@smartstudent.edu',
                'matric' => 'SSU/2024/CSC/004',
                'phone' => '+234 809 333 0104',
                'gender' => 'Female',
                'dept' => $cscDept->id,
                'prog' => $cscProg->id,
                'lvl' => $lvl200->id,
            ],
            [
                'name' => 'Sadiq Abdullahi',
                'email' => 'sadiq.abdullahi@smartstudent.edu',
                'matric' => 'SSU/2024/SEN/001',
                'phone' => '+234 809 333 0105',
                'gender' => 'Male',
                'dept' => $senDept->id,
                'prog' => $senProg->id,
                'lvl' => $lvl200->id,
            ],
        ];

        $students = [];
        foreach ($studentSeeds as $s) {
            $u = User::firstOrCreate(['email' => $s['email']], [
                'role_id' => $studentRole->id,
                'name' => $s['name'],
                'phone' => $s['phone'],
                'is_active' => true,
                'password' => Hash::make('Student@123'),
            ]);
            $students[] = Student::firstOrCreate(['user_id' => $u->id], [
                'matric_number' => $s['matric'],
                'department_id' => $s['dept'],
                'programme_id' => $s['prog'],
                'level_id' => $s['lvl'],
                'admission_session_id' => $prevSession->id,
                'gender' => $s['gender'],
                'address' => 'University Campus Hostels',
                'status' => 'active',
            ]);
        }
        $mainStudent = $students[0];

        // 7. Courses
        $courseDefs = [
            // 100L CSC (First & Second Semesters for historical transcript)
            ['code' => 'CSC 101', 'title' => 'Introduction to Computer Science', 'units' => 3, 'dept' => $cscDept->id, 'lvl' => $lvl100->id, 'sem' => 1, 'elective' => false],
            ['code' => 'MTH 101', 'title' => 'Elementary Mathematics I', 'units' => 3, 'dept' => $cscDept->id, 'lvl' => $lvl100->id, 'sem' => 1, 'elective' => false],
            ['code' => 'CSC 102', 'title' => 'Structured Programming in C', 'units' => 3, 'dept' => $cscDept->id, 'lvl' => $lvl100->id, 'sem' => 2, 'elective' => false],
            // 200L CSC First Semester (eligible for mainStudent right now!)
            ['code' => 'CSC 201', 'title' => 'Computer Programming II (OOP)', 'units' => 3, 'dept' => $cscDept->id, 'lvl' => $lvl200->id, 'sem' => 1, 'elective' => false],
            ['code' => 'CSC 203', 'title' => 'Data Structures & Algorithms', 'units' => 3, 'dept' => $cscDept->id, 'lvl' => $lvl200->id, 'sem' => 1, 'elective' => false],
            ['code' => 'CSC 205', 'title' => 'Database Management Systems', 'units' => 3, 'dept' => $cscDept->id, 'lvl' => $lvl200->id, 'sem' => 1, 'elective' => false],
            ['code' => 'CSC 207', 'title' => 'Discrete Mathematics for Computing', 'units' => 3, 'dept' => $cscDept->id, 'lvl' => $lvl200->id, 'sem' => 1, 'elective' => false],
            ['code' => 'CSC 209', 'title' => 'Web Application Development', 'units' => 3, 'dept' => $cscDept->id, 'lvl' => $lvl200->id, 'sem' => 1, 'elective' => false],
            ['code' => 'CSC 211', 'title' => 'Technical Communication & Ethics', 'units' => 2, 'dept' => $cscDept->id, 'lvl' => $lvl200->id, 'sem' => 1, 'elective' => true],
            // 200L CSC Second Semester
            ['code' => 'CSC 202', 'title' => 'Operating Systems Fundamentals', 'units' => 3, 'dept' => $cscDept->id, 'lvl' => $lvl200->id, 'sem' => 2, 'elective' => false],
            ['code' => 'CSC 204', 'title' => 'Computer Architecture & Organization', 'units' => 3, 'dept' => $cscDept->id, 'lvl' => $lvl200->id, 'sem' => 2, 'elective' => false],
            // 200L SEN
            ['code' => 'SEN 201', 'title' => 'Software Engineering Principles', 'units' => 3, 'dept' => $senDept->id, 'lvl' => $lvl200->id, 'sem' => 1, 'elective' => false],
            // 300L CSC
            ['code' => 'CSC 301', 'title' => 'Compiler Construction', 'units' => 3, 'dept' => $cscDept->id, 'lvl' => $lvl300->id, 'sem' => 1, 'elective' => false],
        ];

        $courses = [];
        foreach ($courseDefs as $c) {
            $courses[$c['code']] = Course::firstOrCreate(['code' => $c['code']], [
                'department_id' => $c['dept'],
                'level_id' => $c['lvl'],
                'semester_number' => $c['sem'],
                'title' => $c['title'],
                'credit_units' => $c['units'],
                'description' => 'Core university module covering '.$c['title'].'.',
                'is_elective' => $c['elective'],
                'is_active' => true,
            ]);
        }

        // 8. Assign Courses to Lecturers for Current Semester
        foreach (['CSC 201', 'CSC 205', 'CSC 209'] as $code) {
            CourseAssignment::firstOrCreate([
                'course_id' => $courses[$code]->id,
                'lecturer_id' => $lecturer1->id,
                'semester_id' => $curSem1->id,
            ], [
                'academic_session_id' => $curSession->id,
                'is_coordinator' => true,
            ]);
        }
        foreach (['CSC 203', 'CSC 207', 'CSC 211'] as $code) {
            CourseAssignment::firstOrCreate([
                'course_id' => $courses[$code]->id,
                'lecturer_id' => $lecturer2->id,
                'semester_id' => $curSem1->id,
            ], [
                'academic_session_id' => $curSession->id,
                'is_coordinator' => true,
            ]);
        }

        // 9. Prior Session Published Results for mainStudent (so GPA & CGPA show immediately!)
        $priorScores = [
            ['course' => $courses['CSC 101'], 'sem' => $prevSem1, 'ca' => 26, 'exam' => 56],
            ['course' => $courses['MTH 101'], 'sem' => $prevSem1, 'ca' => 22, 'exam' => 45],
            ['course' => $courses['CSC 102'], 'sem' => $prevSem2, 'ca' => 27, 'exam' => 58],
        ];
        foreach ($priorScores as $ps) {
            $reg = CourseRegistration::firstOrCreate([
                'student_id' => $mainStudent->id,
                'course_id' => $ps['course']->id,
                'semester_id' => $ps['sem']->id,
            ], [
                'academic_session_id' => $prevSession->id,
                'status' => CourseRegistration::STATUS_REGISTERED,
                'registered_at' => now()->subYear(),
            ]);
            $eval = Result::evaluateScore($ps['ca'], $ps['exam']);
            Result::firstOrCreate([
                'student_id' => $mainStudent->id,
                'course_id' => $ps['course']->id,
                'semester_id' => $ps['sem']->id,
            ], [
                'course_registration_id' => $reg->id,
                'academic_session_id' => $prevSession->id,
                'lecturer_id' => $lecturer1->id,
                'ca_score' => $ps['ca'],
                'exam_score' => $ps['exam'],
                'total_score' => $eval['total_score'],
                'grade' => $eval['grade'],
                'grade_point' => $eval['grade_point'],
                'remark' => $eval['remark'],
                'status' => Result::STATUS_PUBLISHED,
                'published_at' => now()->subMonths(4),
                'published_by' => $adminUser->id,
            ]);
        }

        // 10. Current Semester Course Registrations for CSC 200L students
        $active200Courses = ['CSC 201', 'CSC 203', 'CSC 205', 'CSC 207', 'CSC 209'];
        foreach (array_slice($students, 0, 4) as $st) {
            foreach ($active200Courses as $code) {
                CourseRegistration::firstOrCreate([
                    'student_id' => $st->id,
                    'course_id' => $courses[$code]->id,
                    'semester_id' => $curSem1->id,
                ], [
                    'academic_session_id' => $curSession->id,
                    'status' => CourseRegistration::STATUS_REGISTERED,
                    'registered_at' => now()->subWeeks(3),
                ]);
            }
        }

        // 11. Examination Timetable for Current Semester
        $exams = [
            ['code' => 'CSC 201', 'days' => 14, 'start' => '09:00', 'end' => '11:00', 'venue' => 'LT 1 (Main Auditorium)', 'invigilator' => 'Dr. Amina Bello'],
            ['code' => 'CSC 203', 'days' => 16, 'start' => '13:00', 'end' => '15:00', 'venue' => 'ICT Hall A', 'invigilator' => 'Prof. Emeka Okafor'],
            ['code' => 'CSC 205', 'days' => 18, 'start' => '09:00', 'end' => '11:30', 'venue' => 'Science Complex Hall 2', 'invigilator' => 'Dr. Amina Bello'],
            ['code' => 'CSC 209', 'days' => 20, 'start' => '11:00', 'end' => '13:00', 'venue' => 'Computer Lab 1', 'invigilator' => 'Dr. Amina Bello'],
        ];
        foreach ($exams as $ex) {
            ExaminationTimetable::firstOrCreate([
                'course_id' => $courses[$ex['code']]->id,
                'semester_id' => $curSem1->id,
            ], [
                'academic_session_id' => $curSession->id,
                'exam_date' => now()->addDays($ex['days'])->toDateString(),
                'start_time' => $ex['start'],
                'end_time' => $ex['end'],
                'venue' => $ex['venue'],
                'invigilator' => $ex['invigilator'],
                'instructions' => 'Bring your Student ID card and printed Course Registration Slip.',
            ]);
        }

        // 12. Sample Assignments & Submission
        $assign1 = Assignment::firstOrCreate([
            'course_id' => $courses['CSC 205']->id,
            'semester_id' => $curSem1->id,
            'title' => 'ER Modeling & Normalization Lab',
        ], [
            'lecturer_id' => $lecturer1->id,
            'academic_session_id' => $curSession->id,
            'description' => 'Design a normalized 3NF relational schema for a university library system and submit your SQL DDL script.',
            'max_score' => 20,
            'deadline' => now()->addDays(7),
            'is_published' => true,
        ]);

        Assignment::firstOrCreate([
            'course_id' => $courses['CSC 201']->id,
            'semester_id' => $curSem1->id,
            'title' => 'Polymorphism & Design Patterns Exercise',
        ], [
            'lecturer_id' => $lecturer1->id,
            'academic_session_id' => $curSession->id,
            'description' => 'Implement Strategy and Observer patterns in an object-oriented academic billing simulator.',
            'max_score' => 20,
            'deadline' => now()->addDays(10),
            'is_published' => true,
        ]);

        AssignmentSubmission::firstOrCreate([
            'assignment_id' => $assign1->id,
            'student_id' => $students[1]->id,
        ], [
            'submission_text' => 'Submitted complete 3NF relational diagram and SQL DDL script for all 8 library entities.',
            'submitted_at' => now()->subDays(1),
            'status' => AssignmentSubmission::STATUS_SUBMITTED,
        ]);

        // 13. Sample Attendance Records
        $attDates = [now()->subDays(14)->toDateString(), now()->subDays(7)->toDateString(), now()->subDays(2)->toDateString()];
        foreach ($attDates as $idx => $date) {
            foreach (array_slice($students, 0, 4) as $sIdx => $st) {
                $status = ($idx === 1 && $sIdx === 2) ? Attendance::STATUS_ABSENT : Attendance::STATUS_PRESENT;
                Attendance::firstOrCreate([
                    'course_id' => $courses['CSC 205']->id,
                    'student_id' => $st->id,
                    'attendance_date' => $date,
                ], [
                    'lecturer_id' => $lecturer1->id,
                    'academic_session_id' => $curSession->id,
                    'semester_id' => $curSem1->id,
                    'status' => $status,
                ]);
            }
        }

        // 14. Announcements & Notifications
        Announcement::firstOrCreate([
            'title' => '2025/2026 First Semester Course Registration Open',
        ], [
            'user_id' => $adminUser->id,
            'target_role' => 'all',
            'content' => 'Online course registration for the 2025/2026 First Semester is now open. Students must register between 12 and 24 credit units before the deadline and print their registration slip.',
            'is_pinned' => true,
            'published_at' => now()->subDays(5),
        ]);

        Announcement::firstOrCreate([
            'title' => 'CSC 205 Lab Session Moved to ICT Lab 2',
        ], [
            'user_id' => $lectUser1->id,
            'course_id' => $courses['CSC 205']->id,
            'target_role' => 'course',
            'content' => 'All CSC 205 students should note that Thursday practical sessions will hold in ICT Lab 2 starting this week.',
            'is_pinned' => false,
            'published_at' => now()->subDays(2),
        ]);

        Notification::firstOrCreate([
            'user_id' => $mainStudent->user_id,
            'title' => 'Course Registration Window Open',
        ], [
            'message' => '2025/2026 First Semester registration is open. Review your courses and print your slip.',
            'type' => 'registration',
            'action_url' => '/student/registration',
        ]);

        Notification::firstOrCreate([
            'user_id' => $mainStudent->user_id,
            'title' => 'New Assignment: ER Modeling & Normalization Lab',
        ], [
            'message' => 'Dr. Amina Bello posted a new assignment for CSC 205 due in 7 days.',
            'type' => 'assignment',
            'action_url' => '/student/assignments',
        ]);
    }
}
