<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\HeroSlide; // <-- YEH LINE ADD KI

class AuthController extends Controller
{
    // Show Login Page
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    // Login Process
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $email = $request->input('email');
        $password = $request->input('password');

        // Check if email exists
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email is incorrect.',
            ])->onlyInput('email');
        }

        // Check if password is correct
        if (!Auth::attempt(['email' => $email, 'password' => $password])) {
            return back()->withErrors([
                'password' => 'Password is incorrect.',
            ])->onlyInput('email');
        }

        // Success
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    // Logout Process
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // Dashboard
    public function dashboard()
    {
        $slides = HeroSlide::orderBy('sort_order')->get(); // <-- YEH LINE ADD KI
        return view('admin.dashboard', compact('slides')); // <-- YEH LINE CHANGE KI
    }
}