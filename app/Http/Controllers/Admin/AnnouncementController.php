<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Department;
use App\Models\Notification;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::with(['author', 'department', 'course'])
            ->latest('published_at')
            ->paginate(15);

        $departments = Department::orderBy('name')->get();

        return view('admin.announcements.index', compact('announcements', 'departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string', 'max:4000'],
            'target_role' => ['required', Rule::in(['all', 'student', 'lecturer'])],
            'department_id' => ['nullable', 'exists:departments,id'],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        $announcement = Announcement::create([
            'user_id' => Auth::id(),
            'department_id' => $validated['department_id'] ?? null,
            'target_role' => $validated['target_role'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_pinned' => $request->boolean('is_pinned'),
            'published_at' => now(),
        ]);

        $usersQuery = User::where('is_active', true)->where('id', '!=', Auth::id());
        if ($validated['target_role'] === 'student') {
            $usersQuery->whereHas('role', fn ($q) => $q->where('name', Role::STUDENT));
            if (! empty($validated['department_id'])) {
                $usersQuery->whereHas('student', fn ($sq) => $sq->where('department_id', $validated['department_id']));
            }
        } elseif ($validated['target_role'] === 'lecturer') {
            $usersQuery->whereHas('role', fn ($q) => $q->where('name', Role::LECTURER));
            if (! empty($validated['department_id'])) {
                $usersQuery->whereHas('lecturer', fn ($lq) => $lq->where('department_id', $validated['department_id']));
            }
        }

        foreach ($usersQuery->cursor() as $recipient) {
            $url = $recipient->isStudent() ? route('student.notifications') : ($recipient->isLecturer() ? route('lecturer.announcements') : route('admin.announcements.index'));
            Notification::sendToUser(
                $recipient->id,
                $announcement->title,
                str($announcement->content)->limit(160)->toString(),
                'announcement',
                $url
            );
        }

        return back()->with('success', 'Announcement published and notifications dispatched.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return back()->with('success', 'Announcement removed.');
    }
}
