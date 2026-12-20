<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\CourseMaterial;
use App\Models\CourseRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FileDownloadController extends Controller
{
    public function material(Request $request, CourseMaterial $material): BinaryFileResponse
    {
        $user = $request->user();
        $authorized = $user->isAdmin()
            || ($user->isLecturer() && $user->lecturer?->teachesCourse($material->course_id))
            || ($user->isStudent() && CourseRegistration::where('student_id', $user->student?->id)
                ->where('course_id', $material->course_id)
                ->where('status', CourseRegistration::STATUS_REGISTERED)
                ->exists());

        abort_unless($authorized, 403, 'Unauthorized file access.');
        abort_unless($material->file_path && Storage::disk('local')->exists($material->file_path), 404, 'File not found.');

        return response()->download(Storage::disk('local')->path($material->file_path), $material->file_name);
    }

    public function assignmentAttachment(Request $request, Assignment $assignment): BinaryFileResponse
    {
        $user = $request->user();
        $authorized = $user->isAdmin()
            || ($user->isLecturer() && $user->lecturer?->teachesCourse($assignment->course_id))
            || ($user->isStudent() && CourseRegistration::where('student_id', $user->student?->id)
                ->where('course_id', $assignment->course_id)
                ->where('status', CourseRegistration::STATUS_REGISTERED)
                ->exists());

        abort_unless($authorized, 403, 'Unauthorized file access.');
        abort_unless($assignment->attachment_path && Storage::disk('local')->exists($assignment->attachment_path), 404, 'File not found.');

        return response()->download(Storage::disk('local')->path($assignment->attachment_path), $assignment->attachment_name ?? 'assignment-attachment');
    }

    public function submission(Request $request, AssignmentSubmission $submission): BinaryFileResponse
    {
        $user = $request->user();
        $assignment = $submission->assignment;
        $authorized = $user->isAdmin()
            || ($user->isLecturer() && $user->lecturer?->teachesCourse($assignment->course_id))
            || ($user->isStudent() && $user->student?->id === $submission->student_id);

        abort_unless($authorized, 403, 'Unauthorized file access.');
        abort_unless($submission->file_path && Storage::disk('local')->exists($submission->file_path), 404, 'File not found.');

        return response()->download(Storage::disk('local')->path($submission->file_path), $submission->file_name ?? 'submission');
    }
}
