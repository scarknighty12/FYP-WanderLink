@extends('layouts.sidebar')

@section('content')

<h2 class="welcome-title">Manual Matching</h2>

<!-- Search Section -->
<h3 class="section-title">Search for User</h3>

<div class="search-container">
    <div class="search-box">
        <img src="{{ asset('images/icons/search.svg') }}" alt="Search" class="search-icon">
        <input type="text" class="search-input" placeholder="Search by name...">
    </div>
</div>

<!-- Example Result Card -->
<div class="match-card">
    <div class="avatar">
        <img src="{{ asset('images/profile/roger.png') }}" alt="Avatar">
    </div>

    <div class="match-info">
        <h3>Roger Jackson, 27</h3>
        <p class="desc">Been to 21 countries and counting.</p>
        <p class="rating">Ratings of 5 · 4.57</p>
    </div>

    <button class="connect-btn">Connect</button>
</div>

@endsection
