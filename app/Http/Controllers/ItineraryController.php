<?php

namespace App\Http\Controllers;

use App\Events\UserJoinedTrip;
use App\Models\Itinerary;
use App\Models\User;
use App\Models\UserReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ItineraryController extends Controller
{
    private array $continentOptions = [
        'Africa',
        'Antarctica',
        'Asia',
        'Europe',
        'North America',
        'South America',
        'Oceania',
    ];

    private array $preferenceOptions = [
        'women_only' => 'Women only',
        'adults_only' => '18 and above travellers',
        'budget_travellers' => 'Low budget travellers',
    ];

    private array $travelStyles = [
        'luxury' => 'Luxury',
        'casual' => 'Casual',
        'budget' => 'Budget',
    ];

    public function create(Request $request): View|RedirectResponse
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        return view('user.create_itinerary', [
            'continentOptions' => $this->continentOptions,
            'preferenceOptions' => $this->preferenceOptions,
            'travelStyles' => $this->travelStyles,
            'itinerary' => null,
        ]);
    }

    public function edit(Request $request, Itinerary $itinerary): View|RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($itinerary->user_id !== $user->id) {
            return back()->with('error', 'You can only edit your own trips.');
        }

        $itinerary->load('days');

        return view('user.create_itinerary', [
            'continentOptions' => $this->continentOptions,
            'preferenceOptions' => $this->preferenceOptions,
            'travelStyles' => $this->travelStyles,
            'itinerary' => $itinerary,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'trip_name' => ['required', 'string', 'max:255'],
            'trip_description' => ['nullable', 'string', 'max:2000'],
            'departure_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:departure_date'],
            'continent' => ['required', 'string', Rule::in($this->continentOptions)],
            'open_for' => ['nullable', 'array'],
            'open_for.*' => ['string', Rule::in(array_keys($this->preferenceOptions))],
            'travel_style' => ['required', 'string', Rule::in(array_keys($this->travelStyles))],
            'rules' => ['nullable', 'string', 'max:2000'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'days' => ['required', 'array', 'min:1'],
            'days.*.destination' => ['required', 'string', 'max:255'],
            'days.*.notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('itineraries', 'public');
        }

        $itinerary = $user->itineraries()->create([
            'trip_name' => $data['trip_name'],
            'trip_description' => $data['trip_description'] ?? null,
            'departure_date' => $data['departure_date'],
            'end_date' => $data['end_date'],
            'continent' => $data['continent'],
            'open_for' => $data['open_for'] ?? [],
            'travel_style' => $data['travel_style'],
            'rules' => $data['rules'] ?? null,
            'thumbnail' => $thumbnailPath,
        ]);

        foreach ($data['days'] as $index => $dayData) {
            $itinerary->days()->create([
                'day_number' => $index + 1,
                'destination' => $dayData['destination'],
                'notes' => $dayData['notes'] ?? null,
            ]);
        }

        return redirect()
            ->route('my.trips')
            ->with('success', 'Itinerary created successfully.');
    }

    public function update(Request $request, Itinerary $itinerary): RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($itinerary->user_id !== $user->id) {
            return back()->with('error', 'You can only edit your own trips.');
        }

        $data = $request->validate([
            'trip_name' => ['required', 'string', 'max:255'],
            'trip_description' => ['nullable', 'string', 'max:2000'],
            'departure_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:departure_date'],
            'continent' => ['required', 'string', Rule::in($this->continentOptions)],
            'open_for' => ['nullable', 'array'],
            'open_for.*' => ['string', Rule::in(array_keys($this->preferenceOptions))],
            'travel_style' => ['required', 'string', Rule::in(array_keys($this->travelStyles))],
            'rules' => ['nullable', 'string', 'max:2000'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'days' => ['required', 'array', 'min:1'],
            'days.*.destination' => ['required', 'string', 'max:255'],
            'days.*.notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $thumbnailPath = $itinerary->thumbnail;
        if ($request->hasFile('thumbnail')) {
            if ($itinerary->thumbnail) {
                Storage::disk('public')->delete($itinerary->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')->store('itineraries', 'public');
        }

        $itinerary->update([
            'trip_name' => $data['trip_name'],
            'trip_description' => $data['trip_description'] ?? null,
            'departure_date' => $data['departure_date'],
            'end_date' => $data['end_date'],
            'continent' => $data['continent'],
            'open_for' => $data['open_for'] ?? [],
            'travel_style' => $data['travel_style'],
            'rules' => $data['rules'] ?? null,
            'thumbnail' => $thumbnailPath,
        ]);

        $itinerary->days()->delete();
        foreach ($data['days'] as $index => $dayData) {
            $itinerary->days()->create([
                'day_number' => $index + 1,
                'destination' => $dayData['destination'],
                'notes' => $dayData['notes'] ?? null,
            ]);
        }

        return redirect()
            ->route('my.trips')
            ->with('success', 'Itinerary updated successfully.');
    }

    public function index(Request $request, string $username): View
    {
        $user = User::where('userName', $username)->firstOrFail();

        $itineraries = $user->itineraries()->latest()->get();

        $authUser = $request->user();

        return view('user.itineraries_made', [
            'username' => $username,
            'itineraries' => $itineraries,
            'authUser' => $authUser,
        ]);
    }

    public function upcomingTrips(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $upcomingTrips = $user->itineraries()
            ->whereDate('departure_date', '>=', now()->toDateString())
            ->orderBy('departure_date')
            ->get();

        $joinedTrips = $user->joinedTrips()
            ->whereDate('departure_date', '>=', now()->toDateString())
            ->orderBy('departure_date')
            ->get();

        $completedCreatedTrips = $user->itineraries()
            ->whereDate('end_date', '<', now()->toDateString())
            ->with(['joinedUsers', 'user'])
            ->latest('end_date')
            ->get();

        $completedJoinedTrips = $user->joinedTrips()
            ->whereDate('end_date', '<', now()->toDateString())
            ->with(['joinedUsers', 'user'])
            ->latest('end_date')
            ->get();

        $existingReviews = UserReview::where('reviewer_id', $user->id)
            ->get()
            ->keyBy(function($review) {
                return $review->reviewed_user_id . '-' . $review->itinerary_id;
            });

        return view('user.my_trips', [
            'upcomingTrips' => $upcomingTrips,
            'joinedTrips' => $joinedTrips,
            'completedCreatedTrips' => $completedCreatedTrips,
            'completedJoinedTrips' => $completedJoinedTrips,
            'existingReviews' => $existingReviews,
        ]);
    }

    public function joinTrip(Request $request, Itinerary $itinerary): RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Prevent users from joining their own trips
        if ($itinerary->user_id === $user->id) {
            return back()->with('error', 'You cannot join your own trip.');
        }

        // Check if already joined
        if ($user->joinedTrips()->where('itinerary_id', $itinerary->id)->exists()) {
            return back()->with('error', 'You have already joined this trip.');
        }

        $user->joinedTrips()->attach($itinerary->id);

        // Dispatch event to notify trip owner
        UserJoinedTrip::dispatch($itinerary, $user);

        return back()->with('success', 'Successfully joined the trip!');
    }

    public function leaveTrip(Request $request, Itinerary $itinerary): RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $user->joinedTrips()->detach($itinerary->id);

        return back()->with('success', 'You have left the trip.');
    }
}
