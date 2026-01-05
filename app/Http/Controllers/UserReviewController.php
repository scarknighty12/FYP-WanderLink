<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use App\Models\User;
use App\Models\UserReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserReviewController extends Controller
{
    public function create(Itinerary $itinerary, User $user)
    {
        $authUser = Auth::user();

        if ($authUser->id === $user->id) {
            return back()->with('error', 'You cannot review yourself.');
        }

        $trip = $itinerary->load(['user', 'joinedUsers']);

        $isTripCreator = $trip->user_id === $authUser->id;
        $isTripParticipant = $trip->joinedUsers->contains($authUser->id);
        $isUserInTrip = $trip->user_id === $user->id || $trip->joinedUsers->contains($user->id);

        if (!$isTripCreator && !$isTripParticipant) {
            return back()->with('error', 'You can only review users from trips you participated in.');
        }

        if (!$isUserInTrip) {
            return back()->with('error', 'This user was not part of this trip.');
        }

        if ($trip->end_date->isFuture()) {
            return back()->with('error', 'You can only review users after the trip has ended.');
        }

        $existingReview = UserReview::where('reviewer_id', $authUser->id)
            ->where('reviewed_user_id', $user->id)
            ->where('itinerary_id', $itinerary->id)
            ->first();

        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this user for this trip.');
        }

        return view('user.review_form', [
            'itinerary' => $trip,
            'userToReview' => $user,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reviewed_user_id' => 'required|integer|exists:users,id',
            'itinerary_id' => 'required|integer|exists:itineraries,id',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        $authUser = Auth::user();

        if ($authUser->id === $validated['reviewed_user_id']) {
            return back()->with('error', 'You cannot review yourself.');
        }

        $itinerary = Itinerary::with(['user', 'joinedUsers'])->findOrFail($validated['itinerary_id']);
        $userToReview = User::findOrFail($validated['reviewed_user_id']);

        $isTripCreator = $itinerary->user_id === $authUser->id;
        $isTripParticipant = $itinerary->joinedUsers->contains($authUser->id);
        $isUserInTrip = $itinerary->user_id === $userToReview->id || $itinerary->joinedUsers->contains($userToReview->id);

        if (!$isTripCreator && !$isTripParticipant) {
            return back()->with('error', 'You can only review users from trips you participated in.');
        }

        if (!$isUserInTrip) {
            return back()->with('error', 'This user was not part of this trip.');
        }

        if ($itinerary->end_date->isFuture()) {
            return back()->with('error', 'You can only review users after the trip has ended.');
        }

        $existingReview = UserReview::where('reviewer_id', $authUser->id)
            ->where('reviewed_user_id', $validated['reviewed_user_id'])
            ->where('itinerary_id', $validated['itinerary_id'])
            ->first();

        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this user for this trip.');
        }

        UserReview::create([
            'reviewer_id' => $authUser->id,
            'reviewed_user_id' => $validated['reviewed_user_id'],
            'itinerary_id' => $validated['itinerary_id'],
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
        ]);

        return redirect()->route('my.trips')->with('success', 'Review submitted successfully!');
    }

    public function index(User $user)
    {
        $reviews = UserReview::with(['reviewer', 'itinerary'])
            ->where('reviewed_user_id', $user->id)
            ->latest()
            ->paginate(10);

        $averageRating = $user->averageRating();
        $totalReviews = $user->receivedReviews()->count();

        return view('user.reviews', [
            'user' => $user,
            'reviews' => $reviews,
            'averageRating' => $averageRating,
            'totalReviews' => $totalReviews,
        ]);
    }
}
