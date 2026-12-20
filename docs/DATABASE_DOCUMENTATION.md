# SmartStudent Database Relationship Documentation

**Database Engine:** MySQL 8.0 (`smartstudent`, `utf8mb4_unicode_ci`)  
**ORM / Schema Management:** Laravel 12 Migrations & Eloquent Models

---

## Entity-Relationship Overview

```mermaid
erDiagram
    roles ||--o{ users : "has"
    users ||--o| students : "profile"
    users ||--o| lecturers : "profile"
    users ||--o{ announcements : "authors"
    users ||--o{ notifications : "receives"

    faculties ||--o{ departments : "contains"
    departments ||--o{ programmes : "offers"
    departments ||--o{ students : "enrolls"
    departments ||--o{ lecturers : "employs"
    departments ||--o{ courses : "owns"

    programmes ||--o{ students : "enrolls"
    levels ||--o{ students : "places"
    levels ||--o{ courses : "targets"

    academic_sessions ||--o{ semesters : "has"
    academic_sessions ||--o{ students : "admits"

    courses ||--o{ course_assignments : "assigned_in"
    lecturers ||--o{ course_assignments : "teaches"
    semesters ||--o{ course_assignments : "term"

    students ||--o{ course_registrations : "registers"
    courses ||--o{ course_registrations : "enrolled_by"
    semesters ||--o{ course_registrations : "term"

    course_registrations ||--o| results : "evaluated_by"
    students ||--o{ results : "earns"
    courses ||--o{ results : "assessed_in"
    semesters ||--o{ results : "term"

    courses ||--o{ course_materials : "provides"
    lecturers ||--o{ course_materials : "uploads"

    courses ||--o{ assignments : "has"
    lecturers ||--o{ assignments : "creates"
    assignments ||--o{ assignment_submissions : "receives"
    students ||--o{ assignment_submissions : "submits"

    courses ||--o{ attendance : "tracks"
    students ||--o{ attendance : "marked_in"
    lecturers ||--o{ attendance : "records"

    courses ||--o{ examination_timetables : "scheduled_for"
    semesters ||--o{ examination_timetables : "term"
```

---

## Core Tables & Relationships

| # | Table | Primary Key | Foreign Keys / Key Constraints | Purpose |
|---|---|---|---|---|
| 1 | `roles` | `id` | `name` (unique: `admin`, `lecturer`, `student`) | System user role definitions |
| 2 | `users` | `id` | `role_id` -> `roles.id`, `email` (unique) | Authentication & base user identity |
| 3 | `faculties` | `id` | `code` (unique), `name` (unique) | Academic faculties |
| 4 | `departments` | `id` | `faculty_id` -> `faculties.id`, `code` (unique) | Academic departments |
| 5 | `programmes` | `id` | `department_id` -> `departments.id`, `code` (unique) | Degree programmes (`B.Sc.`, `B.Eng.`) |
| 6 | `levels` | `id` | `code` (unique) | Academic levels (`100`..`400`+) |
| 7 | `academic_sessions` | `id` | `name` (unique) | Academic years (e.g., `2025/2026`) |
| 8 | `semesters` | `id` | `academic_session_id` -> `academic_sessions.id`, unique(`academic_session_id`, `semester_number`) | Semesters & registration window flags |
| 9 | `students` | `id` | `user_id` (unique) -> `users.id`, `matric_number` (unique), `department_id`, `programme_id`, `level_id`, `admission_session_id` | Student academic & personal metadata |
| 10 | `lecturers` | `id` | `user_id` (unique) -> `users.id`, `staff_id` (unique), `department_id` | Lecturer staff records |
| 11 | `courses` | `id` | `department_id`, `level_id`, `code` (unique) | Course catalog with credit units & semester number |
| 12 | `course_assignments` | `id` | `course_id`, `lecturer_id`, `academic_session_id`, `semester_id`, unique(`course_id`, `lecturer_id`, `semester_id`) | Allocates lecturers to courses per semester |
| 13 | `course_registrations` | `id` | `student_id`, `course_id`, `academic_session_id`, `semester_id`, unique(`student_id`, `course_id`, `semester_id`) | Prevents duplicate registrations per semester |
| 14 | `results` | `id` | `course_registration_id`, `student_id`, `course_id`, `academic_session_id`, `semester_id`, `lecturer_id`, `published_by` | Stores CA, Exam, Total, Grade, Grade Point & publication status |
| 15 | `assignments` | `id` | `course_id`, `lecturer_id`, `academic_session_id`, `semester_id` | Course assignments & deadlines |
| 16 | `assignment_submissions` | `id` | `assignment_id`, `student_id`, `graded_by`, unique(`assignment_id`, `student_id`) | Student submissions, files, grades & feedback |
| 17 | `attendance` | `id` | `course_id`, `student_id`, `lecturer_id`, `academic_session_id`, `semester_id`, unique(`course_id`, `student_id`, `attendance_date`) | Daily attendance status per student & course |
| 18 | `examination_timetables` | `id` | `course_id`, `academic_session_id`, `semester_id`, unique(`course_id`, `semester_id`) | Exam dates, start/end times, venues & invigilators |
| 19 | `announcements` | `id` | `user_id`, `course_id` (nullable), `department_id` (nullable) | Campus-wide, role-targeted, or course announcements |
| 20 | `notifications` | `id` | `user_id` -> `users.id`, index(`user_id`, `read_at`, `created_at`) | Personal alerts with read timestamps |
| 21 | `course_materials` | `id` | `course_id`, `lecturer_id`, `academic_session_id`, `semester_id` | Uploaded lecture notes & slides |
| 22 | `system_settings` | `id` | `key` (unique) | Configurable min/max credit units, grading scale & institution settings |
