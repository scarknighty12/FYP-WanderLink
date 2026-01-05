@extends('layouts.sidebar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        body { display: block; height: auto; }
        .reviews-container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .reviews-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid #C4932F; }
        .user-summary { display: flex; align-items: center; gap: 16px; }
        .user-avatar { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid #C4932F; }
        .rating-summary { display: flex; align-items: baseline; gap: 8px; }
        .rating-large { font-size: 2.5rem; font-weight: bold; color: #C4932F; }
        .rating-stars { color: #C4932F; font-size: 1.5rem; }
        .review-count { color: #666; }
        .review-card { background: #fffdf5; border: 2px solid #C4932F; border-radius: 12px; padding: 20px; margin-bottom: 16px; }
        .review-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
        .reviewer-info { display: flex; align-items: center; gap: 12px; }
        .reviewer-avatar { width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 2px solid #C4932F; }
        .reviewer-name { font-weight: bold; }
        .review-date { font-size: 0.85rem; color: #666; }
        .review-rating { display: flex; align-items: center; gap: 4px; background: #C4932F; color: white; padding: 4px 12px; border-radius: 20px; font-weight: bold; }
        .review-trip { font-size: 0.85rem; color: #888; margin-bottom: 8px; }
        .review-text { color: #333; line-height: 1.6; }
        .no-reviews { text-align: center; padding: 40px; color: #666; }
        .pagination { display: flex; justify-content: center; gap: 8px; margin-top: 24px; }
        .pagination a { padding: 8px 16px; border: 2px solid #C4932F; border-radius: 8px; text-decoration: none; color: #333; }
        .pagination .active { background: #C4932F; color: white; }
    </style>
@endpush

@section('content')
<div class="reviews-container">
    <div class="reviews-header">
        <div class="user-summary">
            @if($user->profileImg)
                <img src="{{ asset('storage/' . $user->profileImg) }}" alt="{{ $user->userName }}" class="user-avatar">
            @else
                <div class="user-avatar" style="background: #C4932F; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem;">
                    {{ strtoupper(substr($user->userName, 0, 1)) }}
                </div>
            @endif
            <div>
                <h2 style="margin: 0;">{{ $user->userName }}</h2>
                <div class="rating-summary">
                    @if($totalReviews > 0)
                        <span class="rating-large">{{ number_format($averageRating, 1) }}</span>
                        <span class="rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= round($averageRating))
                                    ★
                                @else
                                    ☆
                                @endif
                            @endfor
                        </span>
                        <span class="review-count">({{ $totalReviews }} {{ $totalReviews === 1 ? 'review' : 'reviews' }})</span>
                    @else
                        <span style="color: #666;">No reviews yet</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @forelse($reviews as $review)
        <div class="review-card">
            <div class="review-header">
                <div class="reviewer-info">
                    @if($review->reviewer->profileImg)
                        <img src="{{ asset('storage/' . $review->reviewer->profileImg) }}" alt="{{ $review->reviewer->userName }}" class="reviewer-avatar">
                    @else
                        <div class="reviewer-avatar" style="background: #C4932F; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem;">
                            {{ strtoupper(substr($review->reviewer->userName, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <span class="reviewer-name">{{ $review->reviewer->userName }}</span>
                        <div class="review-date">{{ $review->created_at->format('d M Y') }}</div>
                    </div>
                </div>
                <div class="review-rating">
                    ★ {{ $review->rating }}
                </div>
            </div>
            <div class="review-trip">Trip: {{ $review->itinerary->trip_name }} ({{ $review->itinerary->departure_date->format('M Y') }})</div>
            @if($review->review)
                <div class="review-text">{{ nl2br(e($review->review)) }}</div>
            @endif
        </div>
    @empty
        <div class="no-reviews">
            <p>{{ $user->userName }} hasn't received any reviews yet.</p>
        </div>
    @endforelse

    @if($reviews->hasPages())
        <div class="pagination">
                            {{ $reviews->links() }}
        </div>
    @endif
</div>
@endsection
