@extends('layouts.sidebar')

@section('content')
<div class="trip-details-header">
    <a href="{{ route('my.trips') }}" class="back-link">← Back to My Trips</a>
</div>

<div class="trip-details-container">
    @if($trip->thumbnail)
        <div class="trip-details-thumbnail">
            <img src="{{ asset('storage/' . $trip->thumbnail) }}" alt="{{ $trip->trip_name }} thumbnail">
        </div>
    @endif

    <div class="trip-details-info">
        <h1 class="trip-details-title">{{ $trip->trip_name }}</h1>

        @if(!$isOwner)
            <p class="trip-details-organizer">
                By {{ $trip->user->userName }}
                @if($trip->user->profileImg)
                    <img src="{{ asset('storage/' . $trip->user->profileImg) }}" alt="{{ $trip->user->userName }}" class="organizer-avatar">
                @else
                    <div class="organizer-avatar-placeholder">
                        {{ strtoupper(substr($trip->user->userName, 0, 1)) }}
                    </div>
                @endif
            </p>
        @endif

        <div class="trip-details-meta">
            <div class="meta-item">
                <span class="meta-label">Departure:</span>
                <span class="meta-value">{{ $trip->departure_date->format('d M Y') }}</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">End Date:</span>
                <span class="meta-value">{{ $trip->end_date->format('d M Y') }}</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Duration:</span>
                <span class="meta-value">{{ $trip->departure_date->diffInDays($trip->end_date) + 1 }} Days</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Continent:</span>
                <span class="meta-value">{{ $trip->continent }}</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Travel Style:</span>
                <span class="meta-value">{{ ucfirst($trip->travel_style) }}</span>
            </div>
        </div>

        @if($trip->trip_description)
            <div class="trip-details-description">
                <h3>Description</h3>
                <p>{{ $trip->trip_description }}</p>
            </div>
        @endif

        @if($trip->open_for && count($trip->open_for) > 0)
            <div class="trip-details-open-for">
                <h3>Looking for</h3>
                <p>{{ implode(', ', array_map(fn($key) => match($key) {
                    'women_only' => 'Women only',
                    'adults_only' => '18 and above travellers',
                    'budget_travellers' => 'Low budget travellers',
                    default => $key
                }, $trip->open_for)) }}</p>
            </div>
        @endif

        @if($trip->rules)
            <div class="trip-details-rules">
                <h3>Rules & Requirements</h3>
                <p>{{ $trip->rules }}</p>
            </div>
        @endif

        <div class="trip-details-actions">
            @if($isOwner)
                @if(!$trip->is_completed && $trip->end_date->isFuture())
                    <a href="{{ route('itineraries.edit', $trip) }}" class="trip-action-btn edit-btn">Edit Trip</a>
                    <form method="POST" action="{{ route('itineraries.complete', $trip) }}" style="display: inline-block;" onsubmit="return confirm('Mark this trip as completed?');">
                        @csrf
                        <button type="submit" class="trip-action-btn complete-btn">Complete Trip</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('itineraries.destroy', $trip) }}" style="display: inline-block;" onsubmit="return confirm('Delete this itinerary? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="trip-action-btn delete-btn">Delete Trip</button>
                </form>
                <a href="{{ route('expense.breakdown', $trip) }}" class="trip-action-btn expense-btn">Expense Splitter</a>
            @else
                @if($hasJoined)
                    @if(!$trip->is_completed)
                        <form method="POST" action="{{ route('leave.trip', $trip) }}" style="display: inline-block;" onsubmit="return confirm('Leave this trip?');">
                            @csrf
                            <button type="submit" class="trip-action-btn leave-btn">Leave Trip</button>
                        </form>
                    @endif
                    <a href="{{ route('expense.breakdown', $trip) }}" class="trip-action-btn expense-btn">Expense Splitter</a>
                @elseif(!$trip->is_completed && $trip->end_date->isFuture())
                    <form method="POST" action="{{ route('join.trip', $trip) }}" style="display: inline-block;" onsubmit="return confirm('Join this trip?');">
                        @csrf
                        <button type="submit" class="trip-action-btn join-btn">Join Trip</button>
                    </form>
                @endif
            @endif
        </div>
    </div>
</div>

@if($trip->days && $trip->days->count() > 0)
    <div class="trip-itinerary-section">
        <h2 class="section-title">Trip Itinerary</h2>
        <div class="days-container">
            @foreach($trip->days->sortBy('day_number') as $day)
                <div class="day-card">
                    <div class="day-header">
                        <span class="day-number">Day {{ $day->day_number }}</span>
                    </div>
                    <h4 class="day-destination">{{ $day->destination }}</h4>
                    @if($day->notes)
                        <p class="day-notes">{{ $day->notes }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endif

@if($trip->joinedUsers && $trip->joinedUsers->count() > 0)
    <div class="trip-participants-section">
        <h2 class="section-title">Travel Buddies ({{ $trip->joinedUsers->count() }})</h2>
        <div class="participants-grid">
            @foreach($trip->joinedUsers as $buddy)
                <div class="participant-card">
                    @if($buddy->profileImg)
                        <img src="{{ asset('storage/' . $buddy->profileImg) }}" alt="{{ $buddy->userName }}" class="participant-avatar">
                    @else
                        <div class="participant-avatar-placeholder">
                            {{ strtoupper(substr($buddy->userName, 0, 1)) }}
                        </div>
                    @endif
                    <span class="participant-name">{{ $buddy->userName }}</span>
                </div>
            @endforeach
        </div>
    </div>
@endif

<style>
    .trip-details-header {
        margin-bottom: 20px;
    }

    .back-link {
        color: #C4932F;
        text-decoration: none;
        font-weight: 500;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    .trip-details-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        margin-bottom: 32px;
    }

    .trip-details-thumbnail {
        width: 100%;
        height: 300px;
        overflow: hidden;
    }

    .trip-details-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .trip-details-info {
        padding: 32px;
    }

    .trip-details-title {
        font-size: 2rem;
        font-weight: 700;
        margin: 0 0 12px 0;
        color: #1a1a1a;
    }

    .trip-details-organizer {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0 0 24px 0;
        color: #666;
        font-size: 1rem;
    }

    .organizer-avatar,
    .organizer-avatar-placeholder {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }

    .organizer-avatar-placeholder {
        background: #C4932F;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
    }

    .trip-details-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .meta-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .meta-label {
        font-size: 0.875rem;
        color: #666;
        font-weight: 500;
    }

    .meta-value {
        font-size: 1rem;
        color: #1a1a1a;
        font-weight: 600;
    }

    .trip-details-description,
    .trip-details-open-for,
    .trip-details-rules {
        margin-bottom: 24px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .trip-details-description h3,
    .trip-details-open-for h3,
    .trip-details-rules h3 {
        font-size: 1.125rem;
        font-weight: 600;
        margin: 0 0 12px 0;
        color: #1a1a1a;
    }

    .trip-details-description p,
    .trip-details-open-for p,
    .trip-details-rules p {
        margin: 0;
        color: #4a4a4a;
        line-height: 1.6;
    }

    .trip-details-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 24px;
    }

    .trip-action-btn {
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        cursor: pointer;
        border: none;
        transition: all 0.2s;
    }

    .edit-btn {
        background: #C4932F;
        color: white;
    }

    .complete-btn {
        background: #28a745;
        color: white;
    }

    .delete-btn {
        background: #b42318;
        color: white;
    }

    .expense-btn {
        background: #6c757d;
        color: white;
    }

    .join-btn {
        background: #28a745;
        color: white;
    }

    .leave-btn {
        background: #b42318;
        color: white;
    }

    .trip-action-btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    .trip-itinerary-section,
    .trip-participants-section {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        padding: 32px;
        margin-bottom: 32px;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0 0 24px 0;
        color: #1a1a1a;
    }

    .days-container {
        display: grid;
        gap: 16px;
    }

    .day-card {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
        border-left: 4px solid #C4932F;
    }

    .day-header {
        margin-bottom: 8px;
    }

    .day-number {
        display: inline-block;
        background: #C4932F;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .day-destination {
        font-size: 1.125rem;
        font-weight: 600;
        margin: 0 0 8px 0;
        color: #1a1a1a;
    }

    .day-notes {
        margin: 0;
        color: #4a4a4a;
        line-height: 1.6;
    }

    .participants-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 16px;
    }

    .participant-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 16px;
        background: #f8f9fa;
        border-radius: 8px;
        text-align: center;
    }

    .participant-avatar,
    .participant-avatar-placeholder {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
    }

    .participant-avatar-placeholder {
        background: #C4932F;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 1.25rem;
    }

    .participant-name {
        font-weight: 600;
        color: #1a1a1a;
    }
</style>
@endsection
