<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->input('login');

        // Support login via email OR phone
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $user  = User::where($field, $login)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'بيانات الدخول غير صحيحة');
        }

        if (!$user->is_active) {
            return back()->with('error', 'حسابك موقوف. تواصل مع الإدارة');
        }

        Auth::login($user, $request->boolean('remember'));

        return $this->redirectByRole($user);
    }

    public function showRegister()
    {
        return view('auth.login'); // same page with tab switch
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:100',
            'phone'                 => 'required|string|unique:users,phone',
            'email'                 => 'nullable|email|unique:users,email',
            'password'              => 'required|min:8|confirmed',
            'role'                  => 'required|in:student,parent,teacher',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'phone'    => $request->phone,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        // Auto-create student profile
        if ($user->role === 'student') {
            StudentProfile::create(['user_id' => $user->id, 'type' => 'center']);
        }

        Auth::login($user);
        return $this->redirectByRole($user);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function redirectByRole(User $user)
    {
        return match ($user->role) {
            'admin', 'teacher' => redirect()->route('admin.dashboard'),
            'student'          => redirect()->route('student.dashboard'),
            'parent'           => redirect()->route('parent.dashboard'),
            default            => redirect('/'),
        };
    }
}
