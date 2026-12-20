<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\StudentRegisterRequest;
use App\Models\AcademicSession;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\Level;
use App\Models\Notification;
use App\Models\Programme;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->to(Auth::user()->dashboardRoute());
        }

        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $programmes = Programme::where('is_active', true)->orderBy('name')->get();
        $levels = Level::orderBy('sort_order')->get();
        $sessions = AcademicSession::where('is_active', true)->orderByDesc('name')->get();

        return view('auth.register', compact(
            'faculties',
            'departments',
            'programmes',
            'levels',
            'sessions'
        ));
    }

    public function register(StudentRegisterRequest $request): RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->to(Auth::user()->dashboardRoute());
        }

        $validated = $request->validated();
        $studentRole = Role::where('name', Role::STUDENT)->firstOrFail();

        DB::transaction(function () use ($validated, $studentRole) {
            $user = User::create([
                'role_id' => $studentRole->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'is_active' => true,
                'password' => Hash::make($validated['password']),
            ]);

            Student::create([
                'user_id' => $user->id,
                'matric_number' => $validated['matric_number'],
                'department_id' => $validated['department_id'],
                'programme_id' => $validated['programme_id'],
                'level_id' => $validated['level_id'],
                'admission_session_id' => $validated['admission_session_id'],
                'status' => 'active',
            ]);

            Notification::sendToUser(
                $user->id,
                'Welcome to SmartStudent',
                'Your student portal account has been activated. Review your profile and register for your semester courses.',
                'system',
                route('student.profile')
            );
        });

        return redirect()
            ->route('login')
            ->withInput(['email' => $validated['email']])
            ->with('success', 'Student account created successfully! You can now sign in with your email and password.');
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->to(Auth::user()->dashboardRoute());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Invalid email address or password.']);
        }

        $user = Auth::user();
        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Your account is inactive. Contact an administrator.']);
        }

        $request->session()->regenerate();

        return redirect()->intended($user->dashboardRoute())
            ->with('success', 'Welcome back, '.$user->name.'!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out securely.');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->with('status', 'If an account matches that email address, a password reset link has been generated.');
        }

        $plainToken = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($plainToken),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', ['token' => $plainToken, 'email' => $user->email]);

        return back()
            ->with('status', 'Password reset instructions have been generated.')
            ->with('demo_reset_url', $resetUrl);
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (! $record || ! Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'This password reset token is invalid or has expired.']);
        }

        if ($record->created_at && now()->diffInMinutes($record->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            return back()->withErrors(['email' => 'This password reset token has expired. Please request a new one.']);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $user->update(['password' => Hash::make($request->password)]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Your password has been reset. You may now sign in.');
    }
}
