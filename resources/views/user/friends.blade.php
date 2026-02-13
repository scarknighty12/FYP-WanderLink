@extends('layouts.sidebar')

@push('styles')
<style>
    .friends-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    .friend-card {
        background: white;
        border: 2px solid #D6A646;
        border-radius: 20px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 15px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .friend-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(214, 166, 70, 0.15);
    }
    .friend-header {
        display: flex;
        gap: 15px;
        align-items: center;
    }
    .friend-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #D6A646;
    }
    .friend-info h3 {
        margin: 0;
        color: #3A2A00;
        font-size: 1.2rem;
    }
    .friend-meta {
        font-size: 0.9rem;
        color: #666;
        margin-top: 4px;
    }
    .friend-bio {
        font-size: 0.95rem;
        color: #444;
        line-height: 1.5;
        flex-grow: 1;
    }
    .friend-actions {
        display: flex;
        gap: 10px;
        margin-top: auto;
        padding-top: 15px;
        border-top: 1px solid #eee;
        flex-wrap: wrap;
    }
    .friend-btn {
        flex: 1;
        padding: 10px;
        border-radius: 12px;
        text-align: center;
        font-weight: 600;
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.2s;
    }
    .btn-chat {
        background: #3A2A00;
        color: white;
    }
    .btn-chat:hover {
        background: #503a00;
    }
    .btn-view {
        background: white;
        color: #3A2A00;
        border: 2px solid #3A2A00;
    }
    .btn-view:hover {
        background: #f8f8f8;
    }
    .btn-report {
        background: #dc2626;
        color: white;
        min-width: fit-content;
    }
    .btn-report:hover {
        background: #b91c1c;
    }
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border: 2px dashed #D6A646;
        border-radius: 20px;
        margin-top: 20px;
    }
    .empty-state h3 {
        color: #3A2A00;
        margin-bottom: 10px;
    }
    .empty-state p {
        color: #666;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')
<div class="header-section">
    <h2 class="welcome-title">My Friends</h2>
    <p class="section-subtitle">Travel buddies you've connected with</p>
</div>

<div class="friends-grid">
    @forelse($friends as $friend)
        @php
            $avatar = $friend->profileImg
                ? asset('storage/' . $friend->profileImg)
                : 'https://ui-avatars.com/api/?background=F6D77A&color=3A2A00&name=' . urlencode($friend->userName);
        @endphp
        <div class="friend-card">
            <div class="friend-header">
                <img src="{{ $avatar }}" alt="{{ $friend->userName }}" class="friend-avatar">
                <div class="friend-info">
                    <h3>{{ $friend->userName }}</h3>
                    <div class="friend-meta">
                        {{ $friend->gender ?? 'Unspecified' }} • {{ $friend->age ?? '?' }} years old
                    </div>
                </div>
            </div>

            <div class="friend-bio">
                {{ $friend->biodata ? \Illuminate\Support\Str::limit($friend->biodata, 100) : 'No bio shared yet.' }}
            </div>

            <div class="friend-actions">
                <a href="{{ route('messages.show', $friend->id) }}" class="friend-btn btn-chat">
                    Message
                </a>
                <a href="{{ route('itineraries.made', ['username' => $friend->userName]) }}" class="friend-btn btn-view">
                    View Trips
                </a>
                <a href="{{ route('report.create', $friend->id) }}" class="friend-btn btn-report">
                    Report
                </a>
            </div>
        </div>
    @empty
        <div class="empty-state" style="grid-column: 1 / -1;">
            <h3>No friends yet</h3>
            <p>Connect with other travelers using our buddy matching features!</p>
            <div style="display: flex; gap: 15px; justify-content: center;">
                <a href="{{ route('automatic.matching') }}" class="connect-btn">Automatic Match</a>
                <a href="{{ route('manual.matching') }}" class="itinerary-link">Manual Search</a>
            </div>
        </div>
    @endforelse
</div>
@endsection
