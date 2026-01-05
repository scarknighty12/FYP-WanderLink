@extends('layouts.sidebar')

@push('styles')
<style>
    .filter-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin: 10px 0 18px; }
    .filter-input { width: 100%; padding: 12px 14px; border: 2px solid #D6A646; border-radius: 14px; background: white; font-size: 1rem; }
    .filters-actions { display: flex; gap: 12px; align-items: center; margin-bottom: 20px; }
    .match-meta { margin: 4px 0; color: #555; font-size: 0.95rem; }
    .empty-state { padding: 20px; background: #fff; border: 2px dashed #D6A646; border-radius: 14px; text-align: center; color: #7a5b00; }
    .match-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; justify-content: flex-end; margin-left: auto; }
    .status-chip { display: inline-block; padding: 6px 10px; border-radius: 12px; font-size: 0.9rem; font-weight: 600; text-transform: capitalize; }
    .status-pending { background: #fff4d5; color: #8b5a00; border: 1px solid #d6a646; }
    .status-approved { background: #e7f6e7; color: #1a7f37; border: 1px solid #6ac085; }
    .status-rejected { background: #fde8e8; color: #b42318; border: 1px solid #f0b3ae; }
</style>
@endpush

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<h2 class="welcome-title">Manual Matching</h2>
<h3 class="section-title">Search for buddies</h3>

<form method="GET" action="{{ route('manual.matching') }}">
    <div class="search-container">
        <div class="search-box">
            <img src="{{ asset('images/icons/search.svg') }}" alt="Search" class="search-icon">
            <input type="text" name="search" class="search-input" placeholder="Search by name..." value="{{ $filters['search'] }}">
        </div>
    </div>

    <div class="filter-grid">
        <select name="gender" class="filter-select">
            <option value="">Any gender</option>
            <option value="Male" {{ $filters['gender'] === 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ $filters['gender'] === 'Female' ? 'selected' : '' }}>Female</option>
        </select>

        <input type="number" name="min_age" class="filter-input" placeholder="Min age" min="0" value="{{ $filters['min_age'] }}">
        <input type="number" name="max_age" class="filter-input" placeholder="Max age" min="0" value="{{ $filters['max_age'] }}">

        <input type="text" name="travelPreference" class="filter-input" placeholder="Destination or travel style" value="{{ $filters['travelPreference'] }}">
    </div>

    <div class="filters-actions">
        <button type="submit" class="connect-btn">Search</button>
        <a href="{{ route('manual.matching') }}" class="itinerary-link">Clear filters</a>
    </div>
</form>

<h3 class="section-title">Matches</h3>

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
            <p class="match-meta">Preference: {{ $match->travelPreference ?? 'Not set' }}</p>
            <p class="match-meta">Gender: {{ $match->gender ?? 'Not shared' }}</p>
            <p class="match-meta">
                <a href="{{ route('user.reviews', $match) }}" class="itinerary-link" style="font-size: 0.85rem;">View Reviews ({{ number_format($match->averageRating(), 1) }}★)</a>
            </p>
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

            <a class="itinerary-link" href="{{ route('messages.show', $match->id) }}">Chat</a>
            @auth
                <a class="itinerary-link" href="{{ route('report.create', $match) }}" style="color: #b42318;">Report</a>
            @endauth
        </div>
    </div>
@empty
    <div class="empty-state">No buddies found. Try broadening your filters.</div>
@endforelse

@endsection
