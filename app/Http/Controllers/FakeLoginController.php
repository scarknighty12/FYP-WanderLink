<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FakeLoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    // Hardcoded login for now
    public function login(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        // Hardcoded sample users
        $users = [
            [
                'username' => 'admin',
                'email' => 'admin@wanderlink.com',
                'password' => '123456',
                'role' => 'admin'
            ],
            [
                'username' => 'ethan',
                'email' => 'ethan@gmail.com',
                'password' => 'password',
                'role' => 'user'
            ]
        ];

        foreach ($users as $user) {
            if (($username === $user['username'] || $username === $user['email']) &&
                $password === $user['password']) {

                return redirect('/dashboard')
                    ->with('success', 'Login successful! Welcome ' . $user['username']);
            }
        }

        return back()->with('error', 'Invalid username or password.');
    }
}
