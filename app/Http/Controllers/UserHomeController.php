<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ItineraryDay;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class UserHomeController extends Controller
{
    public function index()
    {
        $cacheDuration = now()->addMinutes(30);

        // Get top users by review count
        $topUsers = Cache::remember('gamification.top_users', $cacheDuration, function () {
            return User::where('userRole', 'User')
                ->withReviewsCount()
                ->whereHas('receivedReviews')
                ->orderByDesc('reviews_count')
                ->limit(10)
                ->get()
                ->map(function ($user) {
                    $user->average_rating = $user->averageRating();
                    return $user;
                });
        });

        // Get popular destinations
        $popularDestinations = Cache::remember('gamification.destinations', $cacheDuration, function () {
            return ItineraryDay::popularDestinations(10)->get();
        });

        // Get current user's rank
        $currentUserRank = null;
        $currentUserReviewsCount = 0;

        if (auth()->check()) {
            $currentUser = auth()->user();
            $currentUserReviewsCount = $currentUser->receivedReviews()->count();

            if ($currentUserReviewsCount > 0) {
                $currentUserRank = Cache::remember(
                    "gamification.user_rank.{$currentUser->id}",
                    $cacheDuration,
                    function () use ($currentUserReviewsCount) {
                        return DB::table('user_reviews')
                            ->select('reviewed_user_id', DB::raw('COUNT(*) as review_count'))
                            ->groupBy('reviewed_user_id')
                            ->having('review_count', '>', $currentUserReviewsCount)
                            ->count() + 1;
                    }
                );
            }
        }

        return view('user.home', compact(
            'topUsers',
            'popularDestinations',
            'currentUserRank',
            'currentUserReviewsCount'
        ));
    }
}
