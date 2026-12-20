<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lecturer extends Model
{
    protected $fillable = [
        'user_id',
        'staff_id',
        'department_id',
        'title',
        'specialization',
        'office_location',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function courseAssignments(): HasMany
    {
        return $this->hasMany(CourseAssignment::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(CourseMaterial::class);
    }

    public function getFullNameAttribute(): string
    {
        $prefix = $this->title ? trim($this->title).' ' : '';

        return $prefix.($this->user?->name ?? 'Lecturer');
    }

    public function teachesCourse(int $courseId, ?int $semesterId = null): bool
    {
        $query = $this->courseAssignments()->where('course_id', $courseId);
        if ($semesterId !== null) {
            $query->where('semester_id', $semesterId);
        }

        return $query->exists();
    }
}
