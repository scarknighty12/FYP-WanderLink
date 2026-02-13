@extends('layouts.sidebar')

@section('content')

<h2 class="welcome-title">
    List of itineraries made by : {{ $username }}
</h2>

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

<div class="itinerary-grid">
    @forelse($itineraries as $itinerary)
        <div class="itinerary-card">
            @if($itinerary->thumbnail)
                <div class="trip-thumbnail">
                    <img src="{{ asset('storage/' . $itinerary->thumbnail) }}" alt="{{ $itinerary->trip_name }} thumbnail">
                </div>
            @endif
            <h3>{{ $itinerary->trip_name }}</h3>
            <p class="sub-info">
                {{ $itinerary->departure_date->format('d M Y') }}
                &nbsp;&nbsp;&nbsp; · &nbsp;&nbsp;&nbsp;
                {{ $itinerary->days->count() }} Days
            </p>

            @if($itinerary->trip_description)
                <p class="desc">{{ $itinerary->trip_description }}</p>
            @endif

            @if($itinerary->open_for && count($itinerary->open_for) > 0)
                <p class="desc">
                    Looking for: {{ implode(', ', array_map(fn($key) => match($key) {
                        'women_only' => 'Women only',
                        'adults_only' => '18 and above travellers',
                        'budget_travellers' => 'Low budget travellers',
                        default => $key
                    }, $itinerary->open_for)) }}
                </p>
            @endif

            @if($itinerary->is_completed || $itinerary->end_date->isPast())
                <button class="connect-btn" disabled style="opacity: 0.6; cursor: not-allowed; background: #6c757d;">Trip Completed</button>
            @elseif($authUser)
                @if($itinerary->user_id === $authUser->id)
                    <button class="connect-btn" disabled style="opacity: 0.6; cursor: not-allowed;">Your Trip</button>
                @elseif($authUser->joinedTrips()->where('itinerary_id', $itinerary->id)->exists())
                    <form method="POST" action="{{ route('leave.trip', $itinerary) }}">
                        @csrf
                        <button type="submit" class="connect-btn" style="background: #b42318;">Leave Trip</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('join.trip', $itinerary) }}">
                        @csrf
                        <button type="submit" class="connect-btn">Join Trip</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="connect-btn">Login to Join</a>
            @endif
        </div>
    @empty
        <p class="no-itineraries">No itineraries created yet.</p>
    @endforelse
</div>

@endsection
