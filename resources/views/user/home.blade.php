@extends('layouts.sidebar')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/user/home.css') }}">
@endpush

@section('page-header')
    <!-- Empty header - notifications moved to welcome section -->
@endsection

@section('content')

<div class="home-container">

    <!-- Welcome Back Section -->
    @auth()
        <div class="welcome-section">
            <div class="welcome-content">
                <div class="welcome-text">
                    <h1 class="welcome-title">Welcome back, {{ auth()->user()->userName }}!</h1>
                    <p class="welcome-subtitle">Ready for your next adventure?</p>
                </div>
                <!-- Notification Bell -->
                <div class="notification-container">
                    <div class="notification-bell" id="notificationBell">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2C10.3431 2 9 3.34315 9 5V6.17071C6.16528 6.89536 4 9.34683 4 12.2V17L2 19V20H22V19L20 17V12.2C20 9.34683 17.8347 6.89536 15 6.17071V5C15 3.34315 13.6569 2 12 2ZM12 4C12.5523 4 13 4.44772 13 5V6H11V5C11 4.44772 11.4477 4 12 4ZM12 22C13.1046 22 14 21.1046 14 20H10C10 21.1046 10.8954 22 12 22Z" fill="currentColor"/>
                        </svg>
                        <span id="notificationBadge" class="notification-badge" style="display: none;">0</span>
                    </div>

                    <!-- Notification Dropdown -->
                    <div class="notification-dropdown" id="notificationDropdown">
                        <div class="notification-header">
                            <h3>Notifications</h3>
                            <button class="mark-all-read-btn" id="markAllReadBtn">Mark all read</button>
                        </div>
                        <div class="notification-list" id="notificationList">
                            <div class="notification-loading">Loading...</div>
                        </div>
                        <div class="notification-footer">
                            <a href="{{ route('notifications.show-all') }}" id="viewAllNotifications">View all notifications</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endauth

    <!-- Gamification Grid -->
    <div class="gamification-grid">

        <!-- Top Travelers Leaderboard -->
        <div class="gamification-card leaderboard-card">
            <div class="gamification-header">
                <div class="header-icon">🏆</div>
                <div>
                    <h2>Top Travelers</h2>
                    <p>Most reviewed community members</p>
                </div>
            </div>

            @forelse($topUsers as $index => $user)
                <div class="leaderboard-item {{ $index < 3 ? 'top-' . ($index + 1) : '' }}">
                    <div class="rank-badge">
                        @if($index === 0)<span class="medal gold">1</span>
                        @elseif($index === 1)<span class="medal silver">2</span>
                        @elseif($index === 2)<span class="medal bronze">3</span>
                        @else<span class="rank-number">{{ $index + 1 }}</span>
                        @endif
                    </div>

                    <div class="user-avatar">
                        @if($user->profileImg)
                            <img src="{{ asset('storage/' . $user->profileImg) }}" alt="{{ $user->userName }}">
                        @else
                            <div class="avatar-placeholder">{{ strtoupper(substr($user->userName, 0, 1)) }}</div>
                        @endif
                    </div>

                    <div class="user-details">
                        <h3>{{ $user->userName }}</h3>
                        <div class="user-stats">
                            <span class="reviews-badge">💬 {{ $user->reviews_count }} reviews</span>
                            <span class="rating-badge">★ {{ number_format($user->average_rating, 1) }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <p>No reviews yet. Be the first to review a travel buddy!</p>
                </div>
            @endforelse
        </div>

        <!-- Popular Destinations -->
        <div class="gamification-card destinations-card">
            <div class="gamification-header">
                <div class="header-icon">🌍</div>
                <div>
                    <h2>Popular Destinations</h2>
                    <p>Most mentioned in itineraries</p>
                </div>
            </div>

            @forelse($popularDestinations as $destination)
                <div class="destination-item">
                    <div class="destination-name">{{ $destination->destination }}</div>
                    <div class="destination-count">
                        <span class="count-badge">{{ $destination->occurrence_count }}</span>
                        <span class="count-label">trips</span>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <p>No destinations added yet. Create your first itinerary!</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Current User Rank Banner -->
    @auth()
        @if($currentUserRank)
            <div class="user-rank-banner">
                <div class="rank-banner-content">
                    <div class="rank-banner-icon">⭐</div>
                    <div class="rank-banner-text">
                        <h3>Your Rank: #{{ $currentUserRank }}</h3>
                        <p>You've received {{ $currentUserReviewsCount }} review{{ $currentUserReviewsCount !== 1 ? 's' : '' }}!</p>
                    </div>
                    <div class="rank-banner-action">
                        <a href="{{ route('manual.matching') }}" class="btn-action">Find More Buddies</a>
                    </div>
                </div>
            </div>
        @else
            <div class="user-rank-banner no-rank">
                <div class="rank-banner-content">
                    <div class="rank-banner-icon">☆</div>
                    <div class="rank-banner-text">
                        <h3>No Reviews Yet</h3>
                        <p>Complete trips and get reviewed to appear on the leaderboard!</p>
                    </div>
                    <div class="rank-banner-action">
                        <a href="{{ route('manual.matching') }}" class="btn-action">Start Traveling</a>
                    </div>
                </div>
            </div>
        @endif
    @endauth

</div>

@endsection
