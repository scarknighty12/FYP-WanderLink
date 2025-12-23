@extends('layouts.sidebar')

@section('content')

<h2 class="welcome-title">Automatic Matching</h2>

<!-- Search Section -->
<h3 class="section-title">Search for User</h3>

<!-- FILTER DROPDOWN -->
<div class="filter-container">
    <select class="filter-select">
        <option selected disabled>Filter Preference</option>
        <option value="age">Age</option>
        <option value="ratings">Ratings</option>
        <option value="destination">Destination</option>
    </select>
</div>

<p class="filter-label">Filter based on : User ratings</p>

<!-- Example Match Card -->
<div class="match-card">
    <div class="avatar">
        <img src="{{ asset('images/profile/anna.png') }}">
    </div>

    <div class="match-info">
        <h3>Samantha Goode, 23</h3>
        <p class="desc">Looking forward to connect with you!</p>
        <p class="rating">Ratings of 5 · 4.90</p>

        <a href="{{ route('itineraries.made', ['username' => 'Samantha Goode']) }}" class="itinerary-link">
            See itineraries made
        </a>
    </div>

    <button class="connect-btn">Connect</button>
</div>

<div class="match-card">
    <div class="avatar">
        <img src="{{ asset('images/profile/william.png') }}">
    </div>

    <div class="match-info">
        <h3>Jack King, 40</h3>
        <p class="desc">Looking for a friendly fellow travel enthusiast.</p>
        <p class="rating">Ratings of 5 · 4.86</p>

        <a href="{{ route('itineraries.made', ['username' => 'Jack King']) }}" class="itinerary-link">
            See itineraries made
        </a>
    </div>

    <button class="connect-btn">Connect</button>
</div>

@endsection
