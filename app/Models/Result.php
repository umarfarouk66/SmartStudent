<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Result extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'course_registration_id',
        'student_id',
        'course_id',
        'academic_session_id',
        'semester_id',
        'lecturer_id',
        'ca_score',
        'exam_score',
        'total_score',
        'grade',
        'grade_point',
        'remark',
        'status',
        'published_at',
        'published_by',
    ];

    protected function casts(): array
    {
        return [
            'ca_score' => 'float',
            'exam_score' => 'float',
            'total_score' => 'float',
            'grade_point' => 'float',
            'published_at' => 'datetime',
        ];
    }

    public function courseRegistration(): BelongsTo
    {
        return $this->belongsTo(CourseRegistration::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public static function evaluateScore(float $caScore, float $examScore): array
    {
        $total = round($caScore + $examScore, 2);
        $scale = SystemSetting::gradingScale();

        foreach ($scale as $band) {
            if ($total >= (float) $band['min']) {
                return [
                    'total_score' => $total,
                    'grade' => $band['grade'],
                    'grade_point' => (float) $band['point'],
                    'remark' => $band['remark'],
                ];
            }
        }

        return [
            'total_score' => $total,
            'grade' => 'F',
            'grade_point' => 0.0,
            'remark' => 'Fail',
        ];
    }

    public static function computeGpaFromCollection(Collection $results): float
    {
        $totalUnits = 0;
        $totalQualityPoints = 0.0;

        foreach ($results as $result) {
            $units = (int) ($result->course?->credit_units ?? 0);
            if ($units > 0) {
                $totalUnits += $units;
                $totalQualityPoints += $units * (float) $result->grade_point;
            }
        }

        if ($totalUnits === 0) {
            return 0.00;
        }

        return round($totalQualityPoints / $totalUnits, 2);
    }
}
