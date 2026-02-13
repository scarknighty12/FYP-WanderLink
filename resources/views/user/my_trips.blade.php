@extends('layouts.sidebar')

@section('content')

<h2 class="welcome-title">My Upcoming Trips</h2>

@if(session('success'))
    <div class="alert-banner" style="background: #e7f6e7; color: #1a7f37; border-color: #6ac085;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert-banner" style="background: #fde8e8; color: #b42318; border-color: #f0b3ae;">
        {{ session('error') }}
    </div>
@endif

<h3 class="section-title">Created Trips</h3>

@forelse($upcomingTrips as $trip)
    <?php
        $duration = $trip->departure_date->diffInDays($trip->end_date) + 1;
    ?>
    <div class="trip-card" style="cursor: pointer;" onclick="window.location.href='{{ route('trips.show', $trip) }}'">
        @if($trip->thumbnail)
            <a  class="trip-thumbnail-link" href="{{ route('trips.show', $trip) }}">
                <div class="trip-thumbnail">
                    <img src="{{ asset('storage/' . $trip->thumbnail) }}" alt="{{ $trip->trip_name }} thumbnail">
                </div>
            </a>
        @endif
        <h3 class="trip-title">{{ $trip->trip_name }}</h3>

        <div class="trip-meta">
            <span class="trip-date">{{ $trip->departure_date->format('d M Y') }}</span>
            <span class="trip-duration">{{ $duration }} Days</span>
        </div>

        @if($trip->trip_description)
            <p class="trip-desc">{{ $trip->trip_description }}</p>
        @endif

        @if($trip->open_for && count($trip->open_for) > 0)
            <p class="trip-desc">
                Looking for: {{ implode(', ', array_map(fn($key) => match($key) {
                    'women_only' => 'Women only',
                    'adults_only' => '18 and above travellers',
                    'budget_travellers' => 'Low budget travellers',
                    default => $key
                }, $trip->open_for)) }}
            </p>
        @endif

        @if($trip->departure_date->isFuture())
            <button class="trip-status-btn">Upcoming in {{ $trip->departure_date->diffForHumans(['parts' => 2, 'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE]) }}</button>
        @elseif($trip->departure_date->isToday())
            <button class="trip-status-btn">Departing today!</button>
        @else
            <button class="trip-status-btn">Ongoing trip</button>
        @endif

        <div style="margin-top: 12px;" onclick="event.stopPropagation()">
            <a href="{{ route('itineraries.edit', $trip) }}" class="trip-status-btn" style="background: #fbd15b; text-decoration: none; display: inline-block;">Edit Trip</a>
            <form method="POST" action="{{ route('itineraries.complete', $trip) }}" style="display: inline-block; margin-left: 8px;" onsubmit="return confirm('Mark this trip as completed?');">
                @csrf
                <button type="submit" class="trip-status-btn" style="background: #10b981;">Complete Trip</button>
            </form>
            <form method="POST" action="{{ route('itineraries.destroy', $trip) }}" style="display: inline-block; margin-left: 8px;" onsubmit="return confirm('Delete this itinerary? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="trip-status-btn" style="background: #ef4444;">Delete</button>
            </form>
        </div>
    </div>
@empty
    <p class="trip-desc">No upcoming trips planned yet.</p>
@endforelse

<h3 class="section-title" style="margin-top: 32px;">Joined Trips</h3>

@forelse($joinedTrips as $trip)
    <?php
        $duration = $trip->departure_date->diffInDays($trip->end_date) + 1;
    ?>
    <div class="trip-card" style="cursor: pointer;" onclick="window.location.href='{{ route('trips.show', $trip) }}'">
        @if($trip->thumbnail)
            <a  class="trip-thumbnail-link" href="{{ route('trips.show', $trip) }}">
                <div class="trip-thumbnail">
                    <img src="{{ asset('storage/' . $trip->thumbnail) }}" alt="{{ $trip->trip_name }} thumbnail">
                </div>
            </a>
        @endif
        <h3 class="trip-title">{{ $trip->trip_name }}</h3>
        <p class="trip-desc" style="font-size: 0.9rem; color: #666;">By {{ $trip->user->userName }}</p>

        <div class="trip-meta">
            <span class="trip-date">{{ $trip->departure_date->format('d M Y') }}</span>
            <span class="trip-duration">{{ $duration }} Days</span>
        </div>

        @if($trip->trip_description)
            <p class="trip-desc">{{ $trip->trip_description }}</p>
        @endif

        @if($trip->open_for && count($trip->open_for) > 0)
            <p class="trip-desc">
                Looking for: {{ implode(', ', array_map(fn($key) => match($key) {
                    'women_only' => 'Women only',
                    'adults_only' => '18 and above travellers',
                    'budget_travellers' => 'Low budget travellers',
                    default => $key
                }, $trip->open_for)) }}
            </p>
        @endif

        <div style="margin-top: 12px; display: flex; gap: 8px;" onclick="event.stopPropagation()">
            <a href="{{ route('expense.breakdown', $trip) }}" class="trip-status-btn" style="background: #fbd15b; text-decoration: none; display: inline-block;">Expense Splitter</a>
            <form method="POST" action="{{ route('leave.trip', $trip) }}" style="margin: 0;">
                @csrf
                <button type="submit" class="trip-status-btn" style="background: #ef4444;">Leave Trip</button>
            </form>
        </div>
    </div>
@empty
    <p class="trip-desc">No joined trips yet.</p>
@endforelse

<h3 class="section-title" style="margin-top: 32px;">Completed Trips</h3>

@forelse($completedCreatedTrips as $trip)
    <?php
        $duration = $trip->departure_date->diffInDays($trip->end_date) + 1;
    ?>
    <div class="trip-card" style="cursor: pointer;" onclick="window.location.href='{{ route('trips.show', $trip) }}'">
        @if($trip->thumbnail)
            <a class="trip-thumbnail-link" href="{{ route('trips.show', $trip) }}">
                <div class="trip-thumbnail">
                    <img src="{{ asset('storage/' . $trip->thumbnail) }}" alt="{{ $trip->trip_name }} thumbnail">
                </div>
            </a>
        @endif
        <h3 class="trip-title">{{ $trip->trip_name }}</h3>
        <p class="trip-desc" style="font-size: 0.9rem; color: #666;">Trip Organizer</p>

        <div class="trip-meta">
            <span class="trip-date">{{ $trip->departure_date->format('d M Y') }}</span>
            <span class="trip-duration">{{ $duration }} Days</span>
        </div>

        @if($trip->trip_description)
            <p class="trip-desc">{{ $trip->trip_description }}</p>
        @endif

        <p class="trip-desc"><strong>Travel Buddies:</strong></p>
        @if($trip->joinedUsers->count() > 0)
            <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">
                @foreach($trip->joinedUsers as $buddy)
                    <?php
                        $reviewKey = $buddy->id . '-' . $trip->id;
                        $hasReviewed = isset($existingReviews[$reviewKey]);
                    ?>
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; background: #f5f5f5; border-radius: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            @if($buddy->profileImg)
                                <img src="{{ asset('storage/' . $buddy->profileImg) }}" alt="{{ $buddy->userName }}" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                            @else
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: #C4932F; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem;">
                                    {{ strtoupper(substr($buddy->userName, 0, 1)) }}
                                </div>
                            @endif
                            <span>{{ $buddy->userName }}</span>
                        </div>
                        <div style="display: flex; gap: 8px;">
                            @if($hasReviewed)
                                <span class="trip-status-btn" style="background: #10b981; cursor: default;">Reviewed</span>
                            @elseif($trip->is_completed)
                                <a href="{{ route('review.create', [$trip, $buddy]) }}" class="trip-status-btn" style="background: #fbd15b; text-decoration: none; display: inline-block;">Rate</a>
                            @else
                                <span class="trip-status-btn" style="background: #ccc; cursor: default; color: #666;">Rate available after trip ends</span>
                            @endif
                            <a href="{{ route('report.create', $buddy) }}?itinerary={{ $trip->id }}" class="trip-status-btn" style="background: #ef4444; text-decoration: none; display: inline-block;">Report</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="trip-desc" style="color: #888;">No one joined this trip.</p>
        @endif

        <div style="margin-top: 12px; display: flex; gap: 8px;" onclick="event.stopPropagation()">
            <a href="{{ route('expense.breakdown', $trip) }}" class="trip-status-btn" style="background: #fbd15b; text-decoration: none; display: inline-block;">Expense Splitter</a>
            <form method="POST" action="{{ route('itineraries.destroy', $trip) }}" style="margin: 0;" onsubmit="return confirm('Delete this completed itinerary? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="trip-status-btn" style="background: #ef4444;">Delete Trip</button>
            </form>
        </div>
    </div>
@empty

@endforelse

@forelse($completedJoinedTrips as $trip)
    <?php
        $duration = $trip->departure_date->diffInDays($trip->end_date) + 1;
    ?>
    <div class="trip-card" style="cursor: pointer;" onclick="window.location.href='{{ route('trips.show', $trip) }}'">
        @if($trip->thumbnail)
            <a class="trip-thumbnail-link" href="{{ route('trips.show', $trip) }}">
                <div class="trip-thumbnail">
                    <img src="{{ asset('storage/' . $trip->thumbnail) }}" alt="{{ $trip->trip_name }} thumbnail">
                </div>
            </a>
        @endif
        <h3 class="trip-title">{{ $trip->trip_name }}</h3>
        <p class="trip-desc" style="font-size: 0.9rem; color: #666;">By {{ $trip->user->userName }}</p>

        <div class="trip-meta">
            <span class="trip-date">{{ $trip->departure_date->format('d M Y') }}</span>
            <span class="trip-duration">{{ $duration }} Days</span>
        </div>

        @if($trip->trip_description)
            <p class="trip-desc">{{ $trip->trip_description }}</p>
        @endif

        <p class="trip-desc"><strong>Trip Organizer:</strong></p>
        <?php
            $organizer = $trip->user;
            $reviewKey = $organizer->id . '-' . $trip->id;
            $hasReviewed = isset($existingReviews[$reviewKey]);
        ?>
        <div style="display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; background: #f5f5f5; border-radius: 8px; margin-top: 8px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                @if($organizer->profileImg)
                    <img src="{{ asset('storage/' . $organizer->profileImg) }}" alt="{{ $organizer->userName }}" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                @else
                    <div style="width: 32px; height: 32px; border-radius: 50%; background: #C4932F; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem;">
                        {{ strtoupper(substr($organizer->userName, 0, 1)) }}
                    </div>
                @endif
                <span>{{ $organizer->userName }}</span>
            </div>
            <div style="display: flex; gap: 8px;">
                @if($hasReviewed)
                    <span class="trip-status-btn" style="background: #10b981; cursor: default;">Reviewed</span>
                @elseif($trip->is_completed)
                    <a href="{{ route('review.create', [$trip, $organizer]) }}" class="trip-status-btn" style="background: #fbd15b; text-decoration: none; display: inline-block;">Rate</a>
                @else
                    <span class="trip-status-btn" style="background: #ccc; cursor: default; color: #666;">Rate available after trip ends</span>
                @endif
                <a href="{{ route('report.create', $organizer) }}?itinerary={{ $trip->id }}" class="trip-status-btn" style="background: #ef4444; text-decoration: none; display: inline-block;">Report</a>
            </div>
        </div>

        @if($trip->joinedUsers->count() > 1)
            <p class="trip-desc" style="margin-top: 12px;"><strong>Other Travel Buddies:</strong></p>
            <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 8px;">
                @foreach($trip->joinedUsers as $buddy)
                    @if($buddy->id !== auth()->id())
                        <?php
                            $reviewKey = $buddy->id . '-' . $trip->id;
                            $hasReviewed = isset($existingReviews[$reviewKey]);
                        ?>
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; background: #f5f5f5; border-radius: 8px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                @if($buddy->profileImg)
                                    <img src="{{ asset('storage/' . $buddy->profileImg) }}" alt="{{ $buddy->userName }}" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                                @else
                                    <div style="width: 32px; height: 32px; border-radius: 50%; background: #C4932F; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem;">
                                        {{ strtoupper(substr($buddy->userName, 0, 1)) }}
                                    </div>
                                @endif
                                <span>{{ $buddy->userName }}</span>
                            </div>
                            <div style="display: flex; gap: 8px;">
                                @if($hasReviewed)
                                    <span class="trip-status-btn" style="background: #10b981; cursor: default;">Reviewed</span>
                                @elseif($trip->is_completed)
                                    <a href="{{ route('review.create', [$trip, $buddy]) }}" class="trip-status-btn" style="background: #fbd15b; text-decoration: none; display: inline-block;">Rate</a>
                                @else
                                    <span class="trip-status-btn" style="background: #ccc; cursor: default; color: #666;">Rate available after trip ends</span>
                                @endif
                                <a href="{{ route('report.create', $buddy) }}?itinerary={{ $trip->id }}" class="trip-status-btn" style="background: #ef4444; text-decoration: none; display: inline-block;">Report</a>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif

        <div style="margin-top: 12px;" onclick="event.stopPropagation()">
            <a href="{{ route('expense.breakdown', $trip) }}" class="trip-status-btn" style="background: #fbd15b; text-decoration: none; display: inline-block;">Expense Splitter</a>
        </div>
    </div>
@empty
    @if($completedCreatedTrips->isEmpty() && $completedJoinedTrips->isEmpty())
        <p class="trip-desc">No completed trips yet. Completed trips will appear here for rating.</p>
    @endif
@endforelse

@endsection
