<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Semester extends Model
{
    protected $fillable = [
        'academic_session_id',
        'name',
        'semester_number',
        'start_date',
        'end_date',
        'registration_open',
        'registration_deadline',
        'is_current',
    ];

    protected function casts(): array
    {
        return [
            'semester_number' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'registration_open' => 'boolean',
            'registration_deadline' => 'date',
            'is_current' => 'boolean',
        ];
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function courseAssignments(): HasMany
    {
        return $this->hasMany(CourseAssignment::class);
    }

    public function courseRegistrations(): HasMany
    {
        return $this->hasMany(CourseRegistration::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }

    public function examinationTimetables(): HasMany
    {
        return $this->hasMany(ExaminationTimetable::class);
    }

    public static function current(): ?self
    {
        return self::with('academicSession')->where('is_current', true)->first();
    }

    public function isRegistrationOpen(): bool
    {
        if (! $this->registration_open) {
            return false;
        }
        if ($this->registration_deadline && now()->startOfDay()->gt($this->registration_deadline)) {
            return false;
        }

        return true;
    }
}
