@extends('layouts.sidebar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        body { display: block; height: auto; }
        .center-area { min-height: calc(100vh - 60px); display: flex; align-items: center; justify-content: center; }
        .auth-form select, .auth-form textarea { width: 100%; padding: 12px; border-radius: 12px; border: 2px solid #C4932F; background: #fffdf5; outline: none; transition: 0.3s ease; }
        .auth-form select:focus, .auth-form textarea:focus { border-color: #E0A800; box-shadow: 0 0 5px rgba(224,168,0,0.3); }
        .user-info { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
        .user-avatar { width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid #b42318; }
        .warning-text { background: #fde8e8; border: 2px solid #f0b3ae; border-radius: 12px; padding: 12px 16px; margin-bottom: 20px; font-size: 0.9rem; color: #b42318; }
        .trip-reference { background: #fffdf5; border: 2px solid #C4932F; border-radius: 12px; padding: 12px 16px; margin-bottom: 16px; font-size: 0.9rem; }
    </style>
@endpush

@section('content')
<div class="center-area">
<div class="auth-container fade-in">
    <h1 class="auth-title">Report a User</h1>

    @if(session('success'))
        <p class="success-msg" style="background:#ecfdf5;border:2px solid #34d399;color:#065f46;padding:12px 16px;border-radius:12px;margin-bottom:16px;">
            {{ session('success') }}
        </p>
    @endif

    @if(session('error'))
        <p class="error-msg">{{ session('error') }}</p>
    @endif

    <div class="warning-text">
        <strong>Please use this feature responsibly.</strong> False or malicious reports may result in action against your account.
    </div>

    <div class="user-info">
        @if($userToReport->profileImg)
            <img src="{{ asset('storage/' . $userToReport->profileImg) }}" alt="{{ $userToReport->userName }}" class="user-avatar">
        @else
            <div class="user-avatar" style="background: #b42318; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                {{ strtoupper(substr($userToReport->userName, 0, 1)) }}
            </div>
        @endif
        <div>
            <p style="margin: 0; font-weight: bold;">Reporting: {{ $userToReport->userName }}</p>
        </div>
    </div>

    @if($itinerary)
        <div class="trip-reference">
            <p style="margin: 0;"><strong>Related Trip:</strong> {{ $itinerary->trip_name }}</p>
        </div>
    @endif

    <form action="{{ route('report.store') }}" method="POST" class="auth-form">
        @csrf

        <input type="hidden" name="reported_user_id" value="{{ $userToReport->id }}">
        @if($itinerary)
            <input type="hidden" name="itinerary_id" value="{{ $itinerary->id }}">
        @endif

        <div class="form-field">
            <label for="reason">Reason for Report <span style="color: #b42318;">*</span></label>
            <select id="reason" name="reason" required>
                <option value="">Select a reason</option>
                <option value="inappropriate_behavior" {{ old('reason') === 'inappropriate_behavior' ? 'selected' : '' }}>Inappropriate Behavior</option>
                <option value="fraud_scam" {{ old('reason') === 'fraud_scam' ? 'selected' : '' }}>Fraud / Scam</option>
                <option value="no_show" {{ old('reason') === 'no_show' ? 'selected' : '' }}>No Show / Ghosting</option>
                <option value="cancellation_without_notice" {{ old('reason') === 'cancellation_without_notice' ? 'selected' : '' }}>Cancellation Without Notice</option>
                <option value="rude_disrespectful" {{ old('reason') === 'rude_disrespectful' ? 'selected' : '' }}>Rude or Disrespectful</option>
                <option value="safety_concern" {{ old('reason') === 'safety_concern' ? 'selected' : '' }}>Safety Concern</option>
                <option value="other" {{ old('reason') === 'other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>

        <div class="form-field">
            <label for="description">Description <span style="color: #b42318;">*</span></label>
            <textarea id="description" name="description" rows="6" maxlength="2000" required placeholder="Please provide details about what happened. Include dates, specific behaviors, and any other relevant information...">{{ old('description') }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="auth-btn" style="background: #b42318;">Submit Report</button>
            <button type="button" onclick="history.back()" class="auth-btn" style="background: #666; margin-left: 8px;">Cancel</button>
        </div>
    </form>
</div>
</div>
@endsection
