@extends('layouts.sidebar')

@section('content')

<h2 class="welcome-title">My Upcoming Trips</h2>


<!-- ======== TRIP CARD 1 ======== -->
<div class="trip-card">
    <h3 class="trip-title">Snow fun in Switzerland</h3>

    <div class="trip-meta">
        <span class="trip-date">15 Dec 2025</span>
        <span class="trip-duration">4 Days</span>
    </div>

    <p class="trip-desc">
        Specifically made for travellers who want to experience snow!
    </p>

    <button class="trip-status-btn">Upcoming in 67 days</button>
</div>


<!-- ======== TRIP CARD 2 ======== -->
<div class="trip-card">
    <h3 class="trip-title">Exploring Seoul</h3>

    <div class="trip-meta">
        <span class="trip-date">11 Nov 2025</span>
        <span class="trip-duration">5 Days</span>
    </div>

    <p class="trip-desc">
        Looking for those who seek exciting adventures in South Korea.
        I am an experienced traveler so no need to worry!
    </p>

    <button class="trip-status-btn">Upcoming in 51 days</button>
</div>


@endsection
