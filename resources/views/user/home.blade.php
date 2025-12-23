@extends('layouts.sidebar')

@section('content')

<h2 class="welcome-title">Welcome to WanderLink!</h2>

<h3 class="section-title">New Matches</h3>

<div class="match-card">
    <div class="avatar">
        <img src="{{ asset('images/profile/william.png') }}" alt="Avatar">
    </div>
    <div class="match-info">
        <h3>William James, 36</h3>
        <p class="desc">I wish to travel the world with someone who understands the beauty of nature.</p>
        <p class="rating">Ratings of 5 · 4.86</p>
    </div>
</div>

<div class="match-card">
    <div class="avatar">
        <img src="{{ asset('images/profile/anna.png') }}" alt="Avatar">
    </div>
    <div class="match-info">
        <h3>Anna Johnson, 23</h3>
        <p class="desc">My name is Anna, and I love to travel and meet new people!</p>
        <p class="rating">Ratings of 5 · 4.95</p>
    </div>
</div>

@endsection
