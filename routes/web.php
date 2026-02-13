<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserHomeController;
use App\Http\Controllers\AccountSettingsController;
use App\Http\Controllers\BuddyMatchingController;
use App\Http\Controllers\BuddyRequestController;
use App\Http\Controllers\ItineraryController;
use App\Http\Controllers\UserReviewController;
use App\Http\Controllers\UserReportController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\EmergencyContactController;
use App\Http\Controllers\SOSController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return view('landing');
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login-submit', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return "Logged in successfully! (Dashboard placeholder)";
});


Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register-submit', [AuthController::class, 'register'])->name('register.submit');


Route::get('/user/home', [UserHomeController::class, 'index'])->name('user.home');

//Manual Matching
Route::get('/manual-matching', [BuddyMatchingController::class, 'manual'])->name('manual.matching');

// Automatic Matching
Route::get('/automatic-matching', [BuddyMatchingController::class, 'automatic'])->name('automatic.matching');

// List of itineraries made (by user)
Route::get('/itineraries/{username}', [ItineraryController::class, 'index'])->name('itineraries.made');

//My trips page route
Route::get('/my-trips', [ItineraryController::class, 'upcomingTrips'])
    ->middleware('auth')
    ->name('my.trips');

//Trip details view route
Route::get('/trips/{itinerary}', [ItineraryController::class, 'show'])
    ->middleware('auth')
    ->name('trips.show');

//Travel expense spliter page route
Route::get('/expense-splitter', [ExpenseController::class, 'create'])->name('expense.splitter');

// SOS Button Page
Route::get('/sos-button', function () {
    return view('user.sos_button');
})->name('sos.button');

// Public SOS route for guest users (no authentication required)
Route::post('/sos/guest', [SOSController::class, 'guestTrigger'])->name('sos.guest');

// Emergency Contacts Management
Route::middleware('auth')->group(function () {
    Route::get('/emergency-contacts', [EmergencyContactController::class, 'index'])
        ->name('emergency.contacts.index');
    Route::get('/emergency-contacts/create', [EmergencyContactController::class, 'create'])
        ->name('emergency.contacts.create');
    Route::post('/emergency-contacts', [EmergencyContactController::class, 'store'])
        ->name('emergency.contacts.store');
    Route::get('/emergency-contacts/{emergencyContact}/edit', [EmergencyContactController::class, 'edit'])
        ->name('emergency.contacts.edit');
    Route::patch('/emergency-contacts/{emergencyContact}', [EmergencyContactController::class, 'update'])
        ->name('emergency.contacts.update');
    Route::delete('/emergency-contacts/{emergencyContact}', [EmergencyContactController::class, 'destroy'])
        ->name('emergency.contacts.destroy');

    // SOS Alert Routes
    Route::post('/sos/trigger', [SOSController::class, 'trigger'])->name('sos.trigger');
    Route::get('/sos/status', [SOSController::class, 'status'])->name('sos.status');
});

// Messages Page
Route::middleware('auth')->group(function () {
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/poll', [MessageController::class, 'poll'])->name('messages.poll');
    Route::get('/messages/search/users', [MessageController::class, 'searchUsers'])->name('messages.search');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    Route::delete('/messages/{userId}/conversation', [MessageController::class, 'deleteConversation'])->name('messages.deleteConversation');
});

// Account Settings (requires authentication)
Route::middleware('auth')->group(function () {
    Route::get('/create-itinerary', [ItineraryController::class, 'create'])->name('create.itinerary');
    Route::post('/create-itinerary', [ItineraryController::class, 'store'])->name('itineraries.store');
    Route::get('/itineraries/{itinerary}/edit', [ItineraryController::class, 'edit'])->name('itineraries.edit');
    Route::put('/itineraries/{itinerary}', [ItineraryController::class, 'update'])->name('itineraries.update');
    Route::delete('/itineraries/{itinerary}', [ItineraryController::class, 'destroy'])->name('itineraries.destroy');
    Route::post('/itineraries/{itinerary}/complete', [ItineraryController::class, 'complete'])->name('itineraries.complete');

    Route::get('/account/settings', [AccountSettingsController::class, 'edit'])->name('account.settings');
    Route::patch('/account/settings', [AccountSettingsController::class, 'update'])->name('account.settings.update');
    Route::delete('/account/settings', [AccountSettingsController::class, 'destroy'])->name('account.settings.destroy');

    Route::get('/buddy-requests', [BuddyRequestController::class, 'index'])->name('buddy.requests');
    Route::get('/my-friends', [BuddyRequestController::class, 'friends'])->name('user.friends');
    Route::post('/buddy-requests', [BuddyRequestController::class, 'store'])->name('buddy.requests.send');
    Route::patch('/buddy-requests/{buddyRequest}', [BuddyRequestController::class, 'update'])->name('buddy.requests.update');

    // Join/Leave trip routes
    Route::post('/join-trip/{itinerary}', [ItineraryController::class, 'joinTrip'])->name('join.trip');
    Route::post('/leave-trip/{itinerary}', [ItineraryController::class, 'leaveTrip'])->name('leave.trip');

    // User Review routes
    Route::get('/review/{itinerary}/{user}', [UserReviewController::class, 'create'])->name('review.create');
    Route::post('/review', [UserReviewController::class, 'store'])->name('review.store');
    Route::get('/users/{user}/reviews', [UserReviewController::class, 'index'])->name('user.reviews');

    // User Report routes
    Route::get('/report/{user}', [UserReportController::class, 'create'])->name('report.create');
    Route::post('/report', [UserReportController::class, 'store'])->name('report.store');

    // Admin Report Management routes
    Route::get('/admin/reports', [UserReportController::class, 'index'])->name('admin.reports');
    Route::patch('/admin/reports/{report}', [UserReportController::class, 'update'])->name('admin.reports.update');

    // Admin Dashboard routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/stats', [AdminController::class, 'stats'])->name('stats');
        Route::get('/reported-users', [AdminController::class, 'reportedUsers'])->name('reported.users');
        Route::patch('/user-reports/{report}', [AdminController::class, 'updateUserReport'])->name('user.report.update');
        Route::post('/users/{user}/warn', [AdminController::class, 'warnUser'])->name('user.warn');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('user.delete');
        Route::get('/reported-blogs', [AdminController::class, 'reportedBlogs'])->name('reported.blogs');
        Route::patch('/blog-reports/{report}', [AdminController::class, 'updateBlogReport'])->name('blog.report.update');
        Route::post('/blog-posts/{blogPost}/warn', [AdminController::class, 'warnBlogAuthor'])->name('blog.post.warn');
        Route::delete('/blog-posts/{blogPost}', [AdminController::class, 'deleteBlogPost'])->name('blog.post.delete');
        Route::get('/announcements', [AdminController::class, 'announcements'])->name('announcements');
        Route::post('/announcements', [AdminController::class, 'storeAnnouncement'])->name('announcement.store');
        Route::patch('/announcements/{announcement}', [AdminController::class, 'updateAnnouncement'])->name('announcement.update');
        Route::patch('/announcements/{announcement}/toggle', [AdminController::class, 'updateAnnouncement'])->name('announcement.toggle');
        Route::delete('/announcements/{announcement}', [AdminController::class, 'deleteAnnouncement'])->name('announcement.delete');
        Route::get('/account-settings', [AdminController::class, 'accountSettings'])->name('account.settings');
        Route::patch('/account-settings', [AdminController::class, 'updateAccountSettings'])->name('account.settings.update');
    });

    // Expense routes
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expense.history');
    Route::post('/expense-splitter', [ExpenseController::class, 'store'])->name('expense.store');
    Route::get('/expenses/{itinerary}', [ExpenseController::class, 'show'])->name('expense.breakdown');
    Route::delete('/expenses', [ExpenseController::class, 'destroyAll'])->name('expense.destroyAll');

    // Community Blog routes
    Route::get('/community-blog', [CommunityController::class, 'index'])->name('community.blog');
    Route::get('/community-blog/create', [CommunityController::class, 'create'])->name('blog.create');
    Route::post('/community-blog', [CommunityController::class, 'store'])->name('blog.store');
    Route::post('/community-blog/{post}/comment', [CommunityController::class, 'storeComment'])->name('blog.comment');
    Route::post('/community-blog/{post}/comment/{comment}/reply', [CommunityController::class, 'storeReply'])->name('blog.reply');
    Route::post('/community-blog/{post}/like', [CommunityController::class, 'toggleLike'])->name('blog.like');
    Route::delete('/community-blog/{post}', [CommunityController::class, 'destroy'])->name('blog.destroy');
    Route::get('/community-blog/{post}/report', [CommunityController::class, 'createReport'])->name('blog.report.create');
    Route::post('/community-blog/{post}/report', [CommunityController::class, 'storeReport'])->name('blog.report.store');

    // Announcements routes (user view)
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');


    // Notification routes
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unread-count');
        Route::get('/all', [NotificationController::class, 'all'])->name('all');
        Route::get('/show-all', [NotificationController::class, 'showAll'])->name('show-all');
        Route::patch('/{id}/read', [NotificationController::class, 'markAsRead'])->name('mark-read');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
    });
});


