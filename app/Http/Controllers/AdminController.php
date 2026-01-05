<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserReport;
use App\Models\BlogReport;
use App\Models\BlogPost;
use App\Models\Announcement;
use App\Models\Itinerary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

class AdminController extends Controller
{
    use AuthorizesRequests, ValidatesRequests;

    public static function middleware(): array
    {
        return [
            'auth',
            function ($request, $next) {
                if (Auth::user()->userRole !== 'Admin') {
                    abort(403, 'Unauthorized access.');
                }
                return $next($request);
            },
        ];
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_itineraries' => Itinerary::count(),
            'total_blog_posts' => BlogPost::count(),
            'pending_user_reports' => UserReport::where('status', 'pending')->count(),
            'pending_blog_reports' => BlogReport::where('status', 'pending')->count(),
            'active_announcements' => Announcement::where('is_active', true)->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentReports = UserReport::with(['reporter', 'reportedUser'])
            ->latest()
            ->take(5)
            ->get();
        $recentBlogReports = BlogReport::with(['reporter', 'blogPost.author'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentReports', 'recentBlogReports'));
    }

    public function reportedUsers(Request $request)
    {
        $status = $request->query('status', 'all');
        $query = UserReport::with(['reporter', 'reportedUser', 'itinerary']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $reports = $query->latest()->paginate(20);
        $pendingCount = UserReport::where('status', 'pending')->count();

        return view('admin.reported_users', compact('reports', 'status', 'pendingCount'));
    }

    public function updateUserReport(UserReport $report, Request $request)
    {
        $validated = $request->validate([
            'status' => 'required|in:under_review,resolved,dismissed',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $report->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        return back()->with('success', 'Report status updated.');
    }

    public function reportedBlogs(Request $request)
    {
        $status = $request->query('status', 'all');
        $query = BlogReport::with(['reporter', 'blogPost.author']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $reports = $query->latest()->paginate(20);
        $pendingCount = BlogReport::where('status', 'pending')->count();

        return view('admin.reported_blogs', compact('reports', 'status', 'pendingCount'));
    }

    public function updateBlogReport(BlogReport $report, Request $request)
    {
        $validated = $request->validate([
            'status' => 'required|in:under_review,resolved,dismissed',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $report->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        return back()->with('success', 'Blog report status updated.');
    }

    public function announcements(Request $request)
    {
        $status = $request->query('status', 'all');
        $query = Announcement::with('author');

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $announcements = $query->latest()->paginate(20);

        return view('admin.announcements', compact('announcements', 'status'));
    }

    public function storeAnnouncement(Request $request)
    {
        // Convert empty string to null for expires_at before validation
        if ($request->input('expires_at') === '') {
            $request->merge(['expires_at' => null]);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:info,warning,success,update',
            'expires_at' => 'nullable|date|after:now',
        ], [
            'expires_at.after' => 'The expiration date must be in the future.',
        ]);

        Announcement::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'type' => $validated['type'],
            'is_active' => true,
            'published_at' => now(),
            'expires_at' => $validated['expires_at'] ?? null,
            'author_id' => Auth::id(),
        ]);

        return back()->with('success', 'Announcement published successfully.');
    }

    public function updateAnnouncement(Announcement $announcement, Request $request)
    {
        // Convert empty string to null for expires_at before validation
        if ($request->input('expires_at') === '') {
            $request->merge(['expires_at' => null]);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:info,warning,success,update',
            'is_active' => 'boolean',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $announcement->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'type' => $validated['type'],
            'is_active' => $validated['is_active'] ?? false,
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return back()->with('success', 'Announcement updated successfully.');
    }

    public function deleteAnnouncement(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('success', 'Announcement deleted successfully.');
    }

    public function stats()
    {
        // Time-based stats
        $usersThisMonth = User::whereMonth('created_at', now()->month)->count();
        $tripsThisMonth = Itinerary::whereMonth('created_at', now()->month)->count();
        $blogsThisMonth = BlogPost::whereMonth('created_at', now()->month)->count();

        // Status breakdowns
        $userReportsByStatus = UserReport::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $blogReportsByStatus = BlogReport::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // Top users by reviews (from gamification)
        $topUsers = User::withCount('receivedReviews')
            ->having('received_reviews_count', '>', 0)
            ->orderByDesc('received_reviews_count')
            ->take(10)
            ->get();

        // Recent activity summary
        $recentActivity = [
            'users' => User::latest()->take(5)->get(),
            'trips' => Itinerary::latest()->take(5)->get(),
            'blogs' => BlogPost::latest()->take(5)->get(),
        ];

        return view('admin.stats', compact(
            'usersThisMonth',
            'tripsThisMonth',
            'blogsThisMonth',
            'userReportsByStatus',
            'blogReportsByStatus',
            'topUsers',
            'recentActivity'
        ));
    }

    public function accountSettings()
    {
        $user = Auth::user();
        return view('admin.account-settings', compact('user'));
    }

    public function updateAccountSettings(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'userName' => 'required|string|max:255',
            'gender' => 'nullable|in:Male,Female',
            'age' => 'nullable|integer|min:0',
            'biodata' => 'nullable|string|max:255',
            'travelPreference' => 'nullable|string|max:255',
            'emergencyContactName' => 'nullable|string|max:255',
            'emergencyContactPhone' => 'nullable|string|max:50',
            'profileImg' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        // Handle profile image upload
        if ($request->hasFile('profileImg')) {
            $path = $request->file('profileImg')->store('profile', 'public');
            $validated['profileImg'] = $path;
        }

        $user->update($validated);

        return redirect()->route('admin.account.settings')->with('success', 'Account settings updated successfully!');
    }
}
