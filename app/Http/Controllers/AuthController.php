<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Prevent evaluators from using the login form (they use evaluation links)
            $user = Auth::user();
            if ($user->role === 'evaluator') {
                Auth::logout();
                return back()->with('error', 'Evaluator accounts do not use the login form. Use the evaluation links provided by the admin.');
            }

            // Prevent employees who are not yet approved from logging in
            if ($user->role === 'employee' && !$user->approved) {
                Auth::logout();
                return back()->with('error', 'Your account is pending approval by an administrator.');
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->with('error', 'Invalid credentials.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('landing');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'date_hired' => 'required|date',
            'password' => 'required|string|min:6|confirmed',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        $profilePath = null;
        if ($request->hasFile('profile_photo')) {
            $profilePath = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        $user = \App\Models\User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'employee',
            'evaluated' => false,
            'approved' => false,
            'position' => $data['position'],
            'department' => $data['department'],
            'date_hired' => $data['date_hired'],
            'profile_photo_path' => $profilePath,
        ]);

        // Do not auto-login: require admin approval first
        return redirect()->route('login')->with('success', 'Account created and pending admin approval. You will be able to login once an admin approves your account.');
    }
}
