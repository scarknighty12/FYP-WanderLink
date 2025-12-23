<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FakeRegisterController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Hardcoded example — NO database save
        $name = $request->name;
        $email = $request->email;
        $contact = $request->contact;
        $password = $request->password;

        // Fake validation example
        if ($email === "existing@wanderlink.com") {
            return back()->with('error', 'Email already exists (sample validation).');
        }

        return back()->with('success', 'Registration successful! (Hardcoded — user not saved)');
    }
}
