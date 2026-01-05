<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Show the registration form
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle registration with database save
     */
    public function register(Request $request)
    {
        // Validate the incoming request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,userEmail|max:255',
            'contact' => 'nullable|string|max:255',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        // Create the user in the database
        $user = User::create([
            'userName' => $request->name,
            'userEmail' => $request->email,
            'userContact' => $request->contact,
            'password' => Hash::make($request->password),
            'userRole' => 'User', // Default role
        ]);

        // Optionally, log the user in after registration
        Auth::login($user);

        // Redirect to home or dashboard
        return redirect()->route('user.home')->with('success', 'Registration successful! Welcome to WanderLink!');
    }

    /**
     * Show the login form
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login authentication
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        // Attempt to authenticate using userEmail field
        if (Auth::attempt(['userEmail' => $request->email, 'password' => $request->password], $request->remember ?? false)) {
            $request->session()->regenerate();

            // Redirect admin to admin dashboard, regular users to user home
            if (Auth::user()->userRole === 'Admin') {
                return redirect()->intended(route('admin.dashboard'))->with('success', 'Login successful!');
            }

            return redirect()->intended(route('user.home'))->with('success', 'Login successful!');
        }

        return back()->with('error', 'Invalid email or password.')->withInput();
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully!');
    }
}
