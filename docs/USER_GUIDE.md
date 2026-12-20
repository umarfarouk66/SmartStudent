# SmartStudent User Documentation

## Default Seeded Credentials

| Role | Email | Password |
|---|---|---|
| **Administrator** | `admin@smartstudent.edu` | `Admin@123` |
| **Lecturer 1 (Dr. Amina Bello)** | `lecturer@smartstudent.edu` | `Lecturer@123` |
| **Lecturer 2 (Prof. Emeka Okafor)** | `emeka.okafor@smartstudent.edu` | `Lecturer@123` |
| **Student (Farouk Ibrahim - 200L CSC)** | `student@smartstudent.edu` | `Student@123` |
| **Student (Sadiq Abdullahi - 200L SEN)** | `sadiq.abdullahi@smartstudent.edu` | `Student@123` |

---

## 1. Administrator Guide

1. **Login:** Visit `/login` and sign in with Administrator credentials.
2. **Academic Structure:** Use **Manage Departments** to create Faculties, Departments, Programmes, and Academic Levels.
3. **Sessions & Registration Window:** Open **Academic Sessions** to create a session, switch the active semester, and open/close online course registration with an optional deadline.
4. **Students & Lecturers:** Register, edit, search, activate/deactivate, or view profiles in **Manage Students** and **Manage Lecturers**.
5. **Courses & Allocations:** Create courses in **Manage Courses** and assign lecturers for the active semester.
6. **Results Publication:** Review lecturer-submitted scores in **Manage Results** and click **Publish Approved Results** to release grades and notify students.
7. **Examination Timetable:** Add or update exam schedules in **Examination Timetable**; registered students receive automatic notifications.
8. **Reports & Backup:** Export Student or Result CSV reports under **Reports**, and configure credit limits/grading rules or download an SQL backup under **Settings**.

---

## 2. Lecturer Guide

1. **My Courses:** View only the courses assigned to you for each semester and inspect registered class lists.
2. **Course Materials:** Upload lecture notes/slides (PDF, DOC/DOCX, PPT/PPTX, TXT, ZIP up to 10 MB).
3. **Assignments & Submissions:** Publish assignments with deadlines and optional brief attachments, then review and grade student submissions with feedback.
4. **Upload Results:** Enter CA (`0–30`) and Exam (`0–70`) scores for enrolled students. Save as **Draft** or **Submit for Publication** (total score and grade are computed automatically).
5. **Manage Attendance:** Select a course and date to mark students as Present, Absent, Late, or Excused, and monitor cumulative attendance rates.
6. **Announcements:** Post course-specific announcements that automatically notify enrolled students.

---

## 3. Student Guide

1. **Dashboard & Profile:** Track CGPA, credit load, attendance average, upcoming exams, and pending assignments. Update permitted personal contact details and avatar under **My Profile**.
2. **Online Course Registration:** When registration is open, select eligible courses within the configured credit-unit bounds (`12–24` units), submit registration, and print your **Course Registration Slip**.
3. **My Courses:** View enrolled courses, assigned lecturers, and download uploaded lecture materials.
4. **Check Results:** View published semester results, GPA, and CGPA (strictly read-only), and print your **Result Report**.
5. **Examination Timetable, Assignments, Attendance & Notifications:** View exam venues/times, upload assignment submissions, track per-course attendance percentages, and mark notifications as read.
