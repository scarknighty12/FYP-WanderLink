<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FakeLoginController;
use App\Http\Controllers\FakeRegisterController;
use App\Http\Controllers\UserHomeController;

Route::get('/', function () {
    return view('landing');
});


Route::get('/login', [FakeLoginController::class, 'showLogin'])->name('login');
Route::post('/login-submit', [FakeLoginController::class, 'login'])->name('login.submit');

Route::get('/dashboard', function () {
    return "Logged in successfully! (Dashboard placeholder)";
});


Route::get('/register', [FakeRegisterController::class, 'showRegister'])->name('register');
Route::post('/register-submit', [FakeRegisterController::class, 'register'])->name('register.submit');


Route::get('/user/home', [UserHomeController::class, 'index'])->name('user.home');

//Manual Matching
Route::get('/manual-matching', function () {
    return view('user.manual_matching');
})->name('manual.matching');

// Automatic Matching
Route::get('/automatic-matching', function () {
    return view('user.automatic_matching');
})->name('automatic.matching');

// List of itineraries made (by user)
Route::get('/itineraries/{username}', function ($username) {
    return view('user.itineraries_made', compact('username'));
})->name('itineraries.made');

//Create itinerary page route
Route::get('/create-itinerary', function () {
    return view('user.create_itinerary');
})->name('create.itinerary');

//My trips page route
Route::get('/my-trips', function () {
    return view('user.my_trips');
})->name('my.trips');

//Travel expense spliter page route
Route::get('/expense-splitter', function () {
    return view('user.expense_splitter');
})->name('expense.splitter');

// SOS Button Page
Route::get('/sos-button', function () {
    return view('user.sos_button');
})->name('sos.button');

// Emergency Contact Form Page
Route::get('/sos-button/add-contact', function () {
    return view('user.emergency_contact_form');
})->name('sos.add.contact');

// Messages Page
Route::get('/messages', function () {
    return view('user.messages');
})->name('messages');

// COMMUNITY BLOG
Route::get('/community-blog', function () {
    return view('user.community_blog');
})->name('community.blog');

// CREATE BLOG POST
Route::get('/community-blog/create', function () {
    return view('user.blog_form');
})->name('blog.create');

