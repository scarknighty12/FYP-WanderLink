<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of active announcements for users.
     */
    public function index()
    {
        $announcements = Announcement::active()
            ->with('author')
            ->latest('published_at')
            ->paginate(10);

        return view('user.announcements', compact('announcements'));
    }
}
