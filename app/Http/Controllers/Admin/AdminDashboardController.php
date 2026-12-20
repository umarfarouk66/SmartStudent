<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\CourseRegistration;
use App\Models\Department;
use App\Models\ExaminationTimetable;
use App\Models\Lecturer;
use App\Models\Result;
use App\Models\Semester;
use App\Models\Student;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $currentSemester = Semester::current();
        $currentSession = $currentSemester?->academicSession ?? AcademicSession::current();

        $stats = [
            'students' => Student::count(),
            'active_students' => Student::where('status', 'active')->count(),
            'lecturers' => Lecturer::count(),
            'departments' => Department::count(),
            'courses' => Course::where('is_active', true)->count(),
            'registrations' => $currentSemester
                ? CourseRegistration::where('semester_id', $currentSemester->id)->where('status', 'registered')->count()
                : 0,
            'published_results' => $currentSemester
                ? Result::where('semester_id', $currentSemester->id)->where('status', Result::STATUS_PUBLISHED)->count()
                : 0,
            'upcoming_exams' => $currentSemester
                ? ExaminationTimetable::where('semester_id', $currentSemester->id)->count()
                : 0,
        ];

        $recentAnnouncements = Announcement::with('author')->latest('published_at')->take(5)->get();
        $recentStudents = Student::with(['user', 'department', 'level'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats',
            'currentSession',
            'currentSemester',
            'recentAnnouncements',
            'recentStudents'
        ));
    }

    public function reports(Request $request): View
    {
        $semesters = Semester::with('academicSession')->orderByDesc('id')->get();
        $selectedSemesterId = (int) ($request->query('semester_id') ?: (Semester::current()?->id ?? 0));
        $selectedSemester = $semesters->firstWhere('id', $selectedSemesterId);

        $departmentEnrollment = Department::with('faculty')
            ->withCount('students')
            ->withCount('courses')
            ->withCount('lecturers')
            ->orderBy('name')
            ->get();

        $courseStats = collect();
        $gradeDistribution = collect();
        $attendanceSummary = collect();

        if ($selectedSemester) {
            $courseStats = Course::with('department')
                ->withCount(['courseRegistrations as registered_count' => function ($q) use ($selectedSemester) {
                    $q->where('semester_id', $selectedSemester->id)->where('status', 'registered');
                }])
                ->orderBy('code')
                ->get();

            $gradeDistribution = Result::where('semester_id', $selectedSemester->id)
                ->select('grade', DB::raw('COUNT(*) as total'))
                ->groupBy('grade')
                ->orderBy('grade')
                ->pluck('total', 'grade');

            $attendanceSummary = Attendance::where('semester_id', $selectedSemester->id)
                ->with('course')
                ->select(
                    'course_id',
                    DB::raw('COUNT(*) as total_marks'),
                    DB::raw("SUM(CASE WHEN status IN ('present', 'late') THEN 1 ELSE 0 END) as attended_marks")
                )
                ->groupBy('course_id')
                ->get();
        }

        return view('admin.reports', compact(
            'semesters',
            'selectedSemester',
            'departmentEnrollment',
            'courseStats',
            'gradeDistribution',
            'attendanceSummary'
        ));
    }

    public function exportReport(Request $request): StreamedResponse
    {
        $type = $request->query('type', 'enrollment');
        $semesterId = (int) ($request->query('semester_id') ?: (Semester::current()?->id ?? 0));

        $filename = "smartstudent_{$type}_report_".now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($type, $semesterId) {
            $handle = fopen('php://output', 'w');
            if ($type === 'results') {
                fputcsv($handle, ['Matric Number', 'Student Name', 'Course Code', 'Course Title', 'CA', 'Exam', 'Total', 'Grade', 'Status']);
                Result::with(['student.user', 'course'])
                    ->when($semesterId, fn ($q) => $q->where('semester_id', $semesterId))
                    ->chunk(200, function ($rows) use ($handle) {
                        foreach ($rows as $row) {
                            fputcsv($handle, [
                                $row->student?->matric_number,
                                $row->student?->user?->name,
                                $row->course?->code,
                                $row->course?->title,
                                $row->ca_score,
                                $row->exam_score,
                                $row->total_score,
                                $row->grade,
                                $row->status,
                            ]);
                        }
                    });
            } else {
                fputcsv($handle, ['Matric Number', 'Full Name', 'Email', 'Department', 'Programme', 'Level', 'Status']);
                Student::with(['user', 'department', 'programme', 'level'])
                    ->chunk(200, function ($rows) use ($handle) {
                        foreach ($rows as $st) {
                            fputcsv($handle, [
                                $st->matric_number,
                                $st->user?->name,
                                $st->user?->email,
                                $st->department?->name,
                                $st->programme?->name,
                                $st->level?->name,
                                $st->status,
                            ]);
                        }
                    });
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function settings(): View
    {
        $settings = [
            'institution_name' => SystemSetting::getValue('institution_name', 'SmartStudent University'),
            'institution_short_name' => SystemSetting::getValue('institution_short_name', 'SSU'),
            'contact_email' => SystemSetting::getValue('contact_email', 'support@smartstudent.edu'),
            'contact_phone' => SystemSetting::getValue('contact_phone', '+234 800 555 0199'),
            'min_credit_units' => SystemSetting::getValue('min_credit_units', '12'),
            'max_credit_units' => SystemSetting::getValue('max_credit_units', '24'),
            'ca_max_score' => SystemSetting::getValue('ca_max_score', '30'),
            'exam_max_score' => SystemSetting::getValue('exam_max_score', '70'),
        ];

        $gradingScale = SystemSetting::gradingScale();

        return view('admin.settings', compact('settings', 'gradingScale'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'institution_name' => ['required', 'string', 'max:150'],
            'institution_short_name' => ['required', 'string', 'max:20'],
            'contact_email' => ['required', 'email', 'max:150'],
            'contact_phone' => ['required', 'string', 'max:40'],
            'min_credit_units' => ['required', 'integer', 'min:1', 'max:30'],
            'max_credit_units' => ['required', 'integer', 'gte:min_credit_units', 'max:40'],
            'ca_max_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'exam_max_score' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        if (round((float) $validated['ca_max_score'] + (float) $validated['exam_max_score'], 2) !== 100.0) {
            return back()->withInput()->withErrors([
                'exam_max_score' => 'CA max score plus Exam max score must equal 100.',
            ]);
        }

        foreach ($validated as $key => $val) {
            $group = in_array($key, ['min_credit_units', 'max_credit_units'], true)
                ? 'registration'
                : (in_array($key, ['ca_max_score', 'exam_max_score'], true) ? 'grading' : 'general');
            SystemSetting::setValue($key, $val, $group);
        }

        return back()->with('success', 'System settings updated successfully.');
    }

    public function downloadBackup(): StreamedResponse
    {
        $filename = 'smartstudent_backup_'.now()->format('Ymd_His').'.sql';

        return response()->streamDownload(function () {
            $pdo = DB::connection()->getPdo();
            $driver = DB::connection()->getDriverName();

            echo "-- SmartStudent Database Backup\n";
            echo '-- Generated: '.now()->toDateTimeString()."\n";
            echo "-- Driver: {$driver}\n\n";

            if ($driver === 'mysql') {
                $tables = DB::select('SHOW TABLES');
                foreach ($tables as $t) {
                    $arr = (array) $t;
                    $tableName = reset($arr);
                    $createStmt = DB::select("SHOW CREATE TABLE `{$tableName}`");
                    $createRow = (array) $createStmt[0];
                    $createSql = $createRow['Create Table'] ?? '';
                    echo "DROP TABLE IF EXISTS `{$tableName}`;\n{$createSql};\n\n";

                    $rows = DB::table($tableName)->get();
                    foreach ($rows as $row) {
                        $rowArr = (array) $row;
                        $cols = implode('`, `', array_keys($rowArr));
                        $vals = implode(', ', array_map(function ($v) use ($pdo) {
                            if ($v === null) {
                                return 'NULL';
                            }

                            return $pdo->quote((string) $v);
                        }, array_values($rowArr)));
                        echo "INSERT INTO `{$tableName}` (`{$cols}`) VALUES ({$vals});\n";
                    }
                    echo "\n";
                }
            } else {
                echo "-- Backup export format is tailored for MySQL production databases.\n";
            }
        }, $filename, ['Content-Type' => 'application/sql']);
    }
}
