<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // 1. Validation
        $request->validate([
            'email'            => 'required|email|unique:users,email,' . $user->id,
            'password'         => 'required|min:6',
            'confirm_password' => 'required',
        ], [
            'email.unique'             => 'This email is already taken.',
            'password.required'        => 'Password field cannot be empty.',
            'password.min'             => 'Password must be at least 6 characters.',
            'confirm_password.required' => 'Please confirm your password.',
        ]);

        // 2. Manual Confirm Password Match Check
        if ($request->password !== $request->confirm_password) {
            return back()->withErrors(['confirm_password' => 'Confirm password does not match with edited password.'])->withInput();
        }

        // 3. Update Logic (Aapka plain_password logic)
        $user->email = $request->email;
        
        // Agar password change kiya gaya hai
        $user->password = Hash::make($request->password);
        $user->plain_password = $request->password; 
        
        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }
}