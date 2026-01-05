<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use App\Models\User;
use App\Models\UserReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserReportController extends Controller
{
    public function create(Request $request, User $user)
    {
        $authUser = Auth::user();

        if ($authUser->id === $user->id) {
            return back()->with('error', 'You cannot report yourself.');
        }

        $itineraryId = $request->query('itinerary');
        $itinerary = null;

        if ($itineraryId) {
            $itinerary = Itinerary::find($itineraryId);
        }

        return view('user.report_form', [
            'userToReport' => $user,
            'itinerary' => $itinerary,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reported_user_id' => 'required|integer|exists:users,id',
            'itinerary_id' => 'nullable|integer|exists:itineraries,id',
            'reason' => 'required|in:inappropriate_behavior,fraud_scam,no_show,cancellation_without_notice,rude_disrespectful,safety_concern,other',
            'description' => 'nullable|string|max:2000',
        ]);

        $authUser = Auth::user();

        if ($authUser->id === $validated['reported_user_id']) {
            return back()->with('error', 'You cannot report yourself.');
        }

        $existingReport = UserReport::where('reporter_id', $authUser->id)
            ->where('reported_user_id', $validated['reported_user_id'])
            ->where('status', 'pending')
            ->first();

        if ($existingReport) {
            return back()->with('error', 'You already have a pending report for this user.');
        }

        UserReport::create([
            'reporter_id' => $authUser->id,
            'reported_user_id' => $validated['reported_user_id'],
            'reason' => $validated['reason'],
            'description' => $validated['description'] ?? null,
            'itinerary_id' => $validated['itinerary_id'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Report submitted successfully. Our team will review it shortly.');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->userRole !== 'Admin') {
            abort(403, 'Unauthorized access.');
        }

        $reports = UserReport::with(['reporter', 'reportedUser', 'itinerary'])
            ->latest()
            ->paginate(20);

        return view('admin.reports', [
            'reports' => $reports,
        ]);
    }

    public function update(UserReport $report, Request $request)
    {
        $user = Auth::user();

        if ($user->userRole !== 'Admin') {
            abort(403, 'Unauthorized access.');
        }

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
}
