<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BuddyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuddyMatchingController extends Controller
{
    public function manual(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $matches = $this->filteredQuery($filters)->limit(30)->get();
        $requestStatuses = $this->requestStatusesFor($matches);

        if ($request->ajax()) {
            return view('user.partials._match_cards', [
                'matches' => $matches,
                'requestStatuses' => $requestStatuses,
            ])->render();
        }

        return view('user.manual_matching', [
            'matches' => $matches,
            'filters' => $filters,
            'requestStatuses' => $requestStatuses,
        ]);
    }

    public function automatic(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $user = Auth::user();
        $usingProfilePreference = false;

        if ($user && $user->travelPreference && empty($filters['travelPreference'])) {
            $filters['travelPreference'] = $user->travelPreference;
            $usingProfilePreference = true;
        }

        $matches = $this->filteredQuery($filters)->limit(20)->get();
        $requestStatuses = $this->requestStatusesFor($matches);

        if ($request->ajax()) {
            return view('user.partials._match_cards', [
                'matches' => $matches,
                'requestStatuses' => $requestStatuses,
            ])->render();
        }

        return view('user.automatic_matching', [
            'matches' => $matches,
            'filters' => $filters,
            'usingProfilePreference' => $usingProfilePreference,
            'userPreference' => $user?->travelPreference,
            'requestStatuses' => $requestStatuses,
        ]);
    }

    private function validatedFilters(Request $request): array
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'gender' => 'nullable|in:Male,Female,Other,Prefer not to say',
            'min_age' => 'nullable|integer|min:0',
            'max_age' => 'nullable|integer|min:0',
            'travelPreference' => 'nullable|string|max:255',
            'destination_continent' => 'nullable|string|max:255',
            'budget_range' => 'nullable|string|max:255',
            'group_size' => 'nullable|string|max:255',
        ]);

        return array_merge([
            'search' => null,
            'gender' => null,
            'min_age' => null,
            'max_age' => null,
            'travelPreference' => null,
            'destination_continent' => null,
            'budget_range' => null,
            'group_size' => null,
        ], $validated);
    }

    private function filteredQuery(array $filters)
    {
        $query = User::query()->where('userRole', 'User');

        if ($authId = Auth::id()) {
            $query->where('id', '!=', $authId);

            // Exclude users who are already friends (approved status)
            $query->whereDoesntHave('buddyRequestsReceived', function($q) use ($authId) {
                $q->where('sender_id', $authId)->where('status', 'approved');
            })->whereDoesntHave('buddyRequestsSent', function($q) use ($authId) {
                $q->where('receiver_id', $authId)->where('status', 'approved');
            });
        }

        if (!empty($filters['search'])) {
            $query->where('userName', 'like', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }

        if (!empty($filters['min_age'])) {
            $query->where('age', '>=', $filters['min_age']);
        }

        if (!empty($filters['max_age'])) {
            $query->where('age', '<=', $filters['max_age']);
        }

        if (!empty($filters['travelPreference'])) {
            $query->where('travelPreference', 'like', '%' . $filters['travelPreference'] . '%');
        }

        if (!empty($filters['destination_continent'])) {
            $query->whereHas('itineraries', function($q) use ($filters) {
                $q->where('continent', $filters['destination_continent'])
                  ->where('is_completed', false)
                  ->whereDate('end_date', '>=', now()->toDateString());
            });
        }


        return $query->orderBy('userName');
    }

    private function requestStatusesFor($matches)
    {
        $authId = Auth::id();

        if (!$authId || $matches->isEmpty()) {
            return collect();
        }

        $matchIds = $matches->pluck('id')->all();

        $requests = BuddyRequest::where(function ($query) use ($authId, $matchIds) {
            $query->where('sender_id', $authId)->whereIn('receiver_id', $matchIds);
        })->orWhere(function ($query) use ($authId, $matchIds) {
            $query->whereIn('sender_id', $matchIds)->where('receiver_id', $authId);
        })->get();

        return $requests->mapWithKeys(function ($request) use ($authId) {
            $direction = $request->sender_id === $authId ? 'outgoing' : 'incoming';
            $otherUserId = $direction === 'outgoing' ? $request->receiver_id : $request->sender_id;

            return [
                $otherUserId => [
                    'status' => $request->status,
                    'direction' => $direction,
                    'id' => $request->id,
                ],
            ];
        })->all();
    }
}
