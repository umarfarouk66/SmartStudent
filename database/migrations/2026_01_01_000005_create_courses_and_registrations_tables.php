<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('departments')->restrictOnDelete();
            $table->foreignId('level_id')->constrained('levels')->restrictOnDelete();
            $table->unsignedTinyInteger('semester_number')->default(1);
            $table->string('code', 20)->unique();
            $table->string('title');
            $table->unsignedTinyInteger('credit_units')->default(3);
            $table->text('description')->nullable();
            $table->boolean('is_elective')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['department_id', 'level_id', 'semester_number', 'is_active'], 'courses_dept_lvl_sem_active_idx');
        });

        Schema::create('course_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('lecturer_id')->constrained('lecturers')->cascadeOnDelete();
            $table->foreignId('academic_session_id')->constrained('academic_sessions')->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained('semesters')->cascadeOnDelete();
            $table->boolean('is_coordinator')->default(true);
            $table->timestamps();
            $table->unique(['course_id', 'lecturer_id', 'semester_id'], 'course_lecturer_semester_unique');
        });

        Schema::create('course_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('academic_session_id')->constrained('academic_sessions')->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained('semesters')->cascadeOnDelete();
            $table->string('status', 20)->default('registered');
            $table->timestamp('registered_at')->useCurrent();
            $table->timestamps();
            $table->unique(['student_id', 'course_id', 'semester_id'], 'student_course_semester_unique');
            $table->index(['semester_id', 'course_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_registrations');
        Schema::dropIfExists('course_assignments');
        Schema::dropIfExists('courses');
    }
};
