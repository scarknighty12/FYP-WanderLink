<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class FakeLoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    // Hardcoded login for now
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)
                    ->orWhere('email', $request->username)
                    ->first();

        if ($user && password_verify($request->password, $user->password)) {
            return redirect('/dashboard')->with('success', 'Login successful! Welcome ' . $user->username);
        }

        return back()->with('error', 'Invalid username or password.');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:users',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect('/login')->with('success', 'Registration successful! Please log in.');
    }
}
