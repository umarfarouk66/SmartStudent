<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use App\Models\Lecturer;
use App\Models\Notification;
use App\Models\Role;
use App\Models\Student;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $stats = [
            'students' => Schema::hasTable('students') ? Student::count() : 0,
            'lecturers' => Schema::hasTable('lecturers') ? Lecturer::count() : 0,
            'courses' => Schema::hasTable('courses') ? Course::where('is_active', true)->count() : 0,
            'departments' => Schema::hasTable('departments') ? Department::where('is_active', true)->count() : 0,
        ];

        $institutionName = Schema::hasTable('system_settings')
            ? SystemSetting::getValue('institution_name', 'SmartStudent University')
            : 'SmartStudent University';

        return view('public.home', compact('stats', 'institutionName'));
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function features(): View
    {
        return view('public.features');
    }

    public function contact(): View
    {
        $contactEmail = Schema::hasTable('system_settings')
            ? SystemSetting::getValue('contact_email', 'support@smartstudent.edu')
            : 'support@smartstudent.edu';
        $contactPhone = Schema::hasTable('system_settings')
            ? SystemSetting::getValue('contact_phone', '+234 800 555 0199')
            : '+234 800 555 0199';

        return view('public.contact', compact('contactEmail', 'contactPhone'));
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $adminUsers = User::whereHas('role', fn ($q) => $q->where('name', Role::ADMIN))->get();
        foreach ($adminUsers as $admin) {
            Notification::sendToUser(
                $admin->id,
                'Contact Inquiry: '.$validated['subject'],
                "From {$validated['name']} ({$validated['email']}): {$validated['message']}",
                'system',
                route('admin.dashboard')
            );
        }

        return back()->with('success', 'Thank you for contacting SmartStudent. Your message has been received by the administration.');
    }
}
