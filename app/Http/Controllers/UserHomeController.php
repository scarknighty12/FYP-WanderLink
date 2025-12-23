<?php

namespace App\Http\Controllers;

class UserHomeController extends Controller
{
    public function index()
    {
        // Hardcoded – no database needed
        return view('user.home');
    }
}
