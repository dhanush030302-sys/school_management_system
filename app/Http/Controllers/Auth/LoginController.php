<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            switch ($user->role) {
                case 'admin':
                    return redirect()
                        ->route('admin.dashboard')
                        ->with('login_success', 'Welcome back, ' . $user->name . '!');

                case 'teacher':
                    return redirect()
                        ->route('teacher.dashboard')
                        ->with('login_success', 'Welcome back, ' . $user->name . '!');

                case 'student':
                    return redirect()
                        ->route('student.dashboard')
                        ->with('login_success', 'Welcome back, ' . $user->name . '!');

                default:
                    return redirect('/')
                        ->with('login_success', 'Welcome back, ' . $user->name . '!');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('logout_success', 'You have logged out successfully!');
    }
}
