@extends('layouts.sidebar')

@push('styles')
<style>
    .filter-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin: 10px 0 18px; }
    .filter-input { width: 100%; padding: 12px 14px; border: 2px solid #D6A646; border-radius: 14px; background: white; font-size: 1rem; }
    .filter-select { width: 100%; padding: 12px 14px; border: 2px solid #D6A646; border-radius: 14px; background: white; font-size: 1rem; }
    .filters-actions { display: flex; gap: 12px; align-items: center; margin-bottom: 20px; }
    .match-meta { margin: 4px 0; color: #555; font-size: 0.95rem; }
    .tip-banner { background: #fff4d5; border: 2px solid #d6a646; padding: 14px 16px; border-radius: 14px; margin: 10px 0 18px; color: #6b4b00; }
    .empty-state { padding: 20px; background: #fff; border: 2px dashed #D6A646; border-radius: 14px; text-align: center; color: #7a5b00; }
    .match-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; justify-content: flex-end; margin-left: auto; }
    .status-chip { display: inline-block; padding: 6px 10px; border-radius: 12px; font-size: 0.9rem; font-weight: 600; text-transform: capitalize; }
    .status-pending { background: #fff4d5; color: #8b5a00; border: 1px solid #d6a646; }
    .status-approved { background: #e7f6e7; color: #1a7f37; border: 1px solid #6ac085; }
    .status-rejected { background: #fde8e8; color: #b42318; border: 1px solid #f0b3ae; }
    details.filter-dropdown > summary { cursor: pointer; display: inline-block; padding: 8px 12px; border: 2px solid #D6A646; border-radius: 14px; background: #fff; color: #6b4b00; font-weight: 600; }
    details.filter-dropdown[open] > summary { background: #fff4d5; }
</style>
@endpush

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<h2 class="welcome-title">Automatic Matching</h2>

@if($usingProfilePreference)
    <div class="tip-banner">
        Using your saved travel preference: <strong>{{ $userPreference }}</strong>. Adjust the filters below to refine the matches.
    </div>
@endif

<form method="GET" action="{{ route('automatic.matching') }}">
    <details class="filter-dropdown">
        <summary>Filter Preferences</summary>
        <div class="filter-grid">
            <!-- Destination preference (free text) -->
            <input type="text" name="travelPreference" class="filter-input" placeholder="Preferred destination or vibe" value="{{ $filters['travelPreference'] ?? '' }}">

            <!-- Gender -->
            <select name="gender" class="filter-select">
                <option value="">Any gender</option>
                <option value="Male" {{ ($filters['gender'] ?? '') === 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ ($filters['gender'] ?? '') === 'Female' ? 'selected' : '' }}>Female</option>
                <option value="Other" {{ ($filters['gender'] ?? '') === 'Other' ? 'selected' : '' }}>Other</option>
                <option value="Prefer not to say" {{ ($filters['gender'] ?? '') === 'Prefer not to say' ? 'selected' : '' }}>Prefer not to say</option>
            </select>

            <!-- Age range -->
            <input type="number" name="min_age" class="filter-input" placeholder="Min age" min="0" value="{{ $filters['min_age'] ?? '' }}">
            <input type="number" name="max_age" class="filter-input" placeholder="Max age" min="0" value="{{ $filters['max_age'] ?? '' }}">

            <!-- Destination continent -->
            <select name="destination_continent" class="filter-select">
                @php $continent = $filters['destination_continent'] ?? ''; @endphp
                <option value="">Any continent</option>
                <option value="Africa" {{ $continent === 'Africa' ? 'selected' : '' }}>Africa</option>
                <option value="Asia" {{ $continent === 'Asia' ? 'selected' : '' }}>Asia</option>
                <option value="Europe" {{ $continent === 'Europe' ? 'selected' : '' }}>Europe</option>
                <option value="North America" {{ $continent === 'North America' ? 'selected' : '' }}>North America</option>
                <option value="South America" {{ $continent === 'South America' ? 'selected' : '' }}>South America</option>
                <option value="Oceania" {{ $continent === 'Oceania' ? 'selected' : '' }}>Oceania</option>
                <option value="Antarctica" {{ $continent === 'Antarctica' ? 'selected' : '' }}>Antarctica</option>
            </select>

            <!-- Budget range -->
            <select name="budget_range" class="filter-select">
                @php $budget = $filters['budget_range'] ?? ''; @endphp
                <option value="">Any budget</option>
                <option value="under_500" {{ $budget === 'under_500' ? 'selected' : '' }}>Under $500</option>
                <option value="500_1000" {{ $budget === '500_1000' ? 'selected' : '' }}>$500 – $1,000</option>
                <option value="1000_2000" {{ $budget === '1000_2000' ? 'selected' : '' }}>$1,000 – $2,000</option>
                <option value="2000_5000" {{ $budget === '2000_5000' ? 'selected' : '' }}>$2,000 – $5,000</option>
                <option value="over_5000" {{ $budget === 'over_5000' ? 'selected' : '' }}>Over $5,000</option>
            </select>

            <!-- Amount of people travelling -->
            <select name="group_size" class="filter-select">
                @php $group = $filters['group_size'] ?? ''; @endphp
                <option value="">Any group size</option>
                <option value="1" {{ $group === '1' ? 'selected' : '' }}>Solo (1)</option>
                <option value="2" {{ $group === '2' ? 'selected' : '' }}>Pair (2)</option>
                <option value="3" {{ $group === '3' ? 'selected' : '' }}>3</option>
                <option value="4" {{ $group === '4' ? 'selected' : '' }}>4</option>
                <option value="5_plus" {{ $group === '5_plus' ? 'selected' : '' }}>5+</option>
            </select>

            <!-- Name search -->
            <input type="text" name="search" class="filter-input" placeholder="Name contains" value="{{ $filters['search'] ?? '' }}">
        </div>
    </details>

    <div class="filters-actions">
        <button type="submit" class="connect-btn">Refresh matches</button>
        <a href="{{ route('automatic.matching') }}" class="itinerary-link">Reset</a>
    </div>
</form>

<h3 class="section-title">Recommended buddies</h3>

@forelse($matches as $match)
    @php
        $avatar = $match->profileImg
            ? asset('storage/' . $match->profileImg)
            : 'https://ui-avatars.com/api/?background=F6D77A&color=3A2A00&name=' . urlencode($match->userName);
        $status = $requestStatuses[$match->id] ?? null;
    @endphp
    <div class="match-card">
        <div class="avatar">
            <img src="{{ $avatar }}" alt="{{ $match->userName }}">
        </div>

        <div class="match-info">
            <h3>{{ $match->userName }}{{ $match->age ? ', ' . $match->age : '' }}</h3>
            <p class="desc">{{ $match->biodata ? Str::limit($match->biodata, 120) : 'No bio added yet.' }}</p>
            <p class="match-meta">Preference match: {{ $match->travelPreference ?? 'Not set' }}</p>
            <p class="match-meta">Gender: {{ $match->gender ?? 'Not shared' }}</p>
            <p class="match-meta">
                <a href="{{ route('user.reviews', $match) }}" class="itinerary-link" style="font-size: 0.85rem;">View Reviews ({{ number_format($match->averageRating(), 1) }}★)</a>
            </p>
            <a href="{{ route('itineraries.made', ['username' => $match->userName]) }}" class="itinerary-link">See itineraries made</a>
        </div>

        <div class="match-actions">
            @guest
                <a class="itinerary-link" href="{{ route('login') }}">Log in to send request</a>
            @else
                @if(!$status)
                    <form method="POST" action="{{ route('buddy.requests.send') }}">
                        @csrf
                        <input type="hidden" name="receiver_id" value="{{ $match->id }}">
                        <button type="submit" class="connect-btn">Send Request</button>
                    </form>
                @elseif($status['direction'] === 'outgoing')
                    <span class="status-chip status-{{ $status['status'] }}">Request {{ $status['status'] }}</span>
                @else
                    <span class="status-chip status-{{ $status['status'] }}">Incoming {{ $status['status'] }}</span>

                    @if($status['status'] === 'pending')
                        <form method="POST" action="{{ route('buddy.requests.update', $status['id']) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="connect-btn">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('buddy.requests.update', $status['id']) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="itinerary-link">Reject</button>
                        </form>
                    @endif
                @endif
            @endguest

            <a class="itinerary-link" href="{{ route('messages') }}">Chat</a>
            @auth
                <a class="itinerary-link" href="{{ route('report.create', $match) }}" style="color: #b42318;">Report</a>
            @endauth
        </div>
    </div>
@empty
    <div class="empty-state">No automatic matches yet. Try loosening the filters.</div>
@endforelse

@endsection
