@extends('layouts.sidebar')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
<style>
    body {
        display: block;
        height: auto;
    }

    .center-area {
        min-height: calc(100vh - 60px);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .auth-form select,
    .auth-form textarea {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        border: 2px solid #C4932F;
        background: #fffdf5;
        outline: none;
        transition: 0.3s ease;
    }

    .auth-form select:focus,
    .auth-form textarea:focus {
        border-color: #E0A800;
        box-shadow: 0 0 5px rgba(224,168,0,0.3);
    }

    .rating-container {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
    }

    .rating-option {
        display: flex;
        align-items: center;
        gap: 4px;
        cursor: pointer;
    }

    .rating-option input[type="radio"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }

    .rating-option label {
        cursor: pointer;
        margin: 0;
        font-size: 1.2rem;
    }

    .trip-info {
        background: #fffdf5;
        border: 2px solid #C4932F;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 20px;
    }

    .trip-info p {
        margin: 4px 0;
        color: #555;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .user-avatar {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #C4932F;
    }

    .auth-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }

    .auth-btn.cancel-btn {
        background: #ec2727;
    }
</style>
@endpush

@section('content')
<div class="center-area">
<div class="auth-container fade-in">

    <h1 class="auth-title">Rate Your Travel Buddy</h1>

    @if(session('error'))
        <p class="error-msg">{{ session('error') }}</p>
    @endif

    <div class="trip-info">
        <p><strong>Trip:</strong> {{ $itinerary->trip_name }}</p>
        <p>
            <strong>Dates:</strong>
            {{ $itinerary->departure_date->format('d M Y') }}
            -
            {{ $itinerary->end_date->format('d M Y') }}
        </p>
    </div>

    <div class="user-info">
        @if($userToReview->profileImg)
            <img src="{{ asset('storage/' . $userToReview->profileImg) }}"
                 alt="{{ $userToReview->userName }}"
                 class="user-avatar">
        @else
            <div class="user-avatar"
                 style="background:#C4932F;display:flex;align-items:center;justify-content:center;color:white;font-size:1.5rem;">
                {{ strtoupper(substr($userToReview->userName, 0, 1)) }}
            </div>
        @endif

        <div>
            <p style="margin:0;font-weight:bold;">
                {{ $userToReview->userName }}
            </p>
            <p style="margin:0;font-size:0.9rem;color:#666;">
                How was your experience with {{ $userToReview->userName }}?
            </p>
        </div>
    </div>

    <form action="{{ route('review.store') }}" method="POST" class="auth-form">
        @csrf

        <input type="hidden" name="reviewed_user_id" value="{{ $userToReview->id }}">
        <input type="hidden" name="itinerary_id" value="{{ $itinerary->id }}">

        <div class="form-field">
            <label>
                Rating <span style="color:#b42318;">*</span>
            </label>

            <div class="rating-container">
                @for($i = 1; $i <= 5; $i++)
                    <div class="rating-option">
                        <input type="radio"
                               id="rating{{ $i }}"
                               name="rating"
                               value="{{ $i }}"
                               required>
                        <label for="rating{{ $i }}">{{ $i }}</label>
                    </div>
                @endfor
                <span style="color:#666;">(1 = Poor, 5 = Excellent)</span>
            </div>
        </div>

        <div class="form-field">
            <label for="review">Review (Optional)</label>
            <textarea id="review"
                      name="review"
                      rows="5"
                      maxlength="1000"
                      placeholder="Share your experience traveling with {{ $userToReview->userName }}...">{{ old('review') }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="auth-btn">
                Submit Review
            </button>

            <a href="{{ route('my.trips') }}" class="auth-btn cancel-btn">
                Cancel
            </a>
        </div>
    </form>

</div>
</div>
@endsection
