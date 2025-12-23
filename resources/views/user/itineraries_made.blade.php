@extends('layouts.sidebar')

@section('content')

<h2 class="welcome-title">
    List of itineraries made by : {{ $username }}
</h2>

<div class="itinerary-grid">

    <!-- Card 1 -->
    <div class="itinerary-card">
        <h3>A Fun Weekend at Thailand</h3>
        <p class="sub-info">23 Sept 2025 &nbsp;&nbsp;&nbsp; · &nbsp;&nbsp;&nbsp; 3 Days</p>

        <p class="desc">
            Looking for: Women Only, especially those travelling for the first time.
        </p>

        <button class="connect-btn">Join Trip</button>
    </div>

    <!-- Card 2 -->
    <div class="itinerary-card">
        <h3>Exploring Seoul</h3>
        <p class="sub-info">11 Nov 2025 &nbsp;&nbsp;&nbsp; · &nbsp;&nbsp;&nbsp; 5 Days</p>

        <p class="desc">
            For adventurers seeking exciting experiences in South Korea!
        </p>

        <button class="connect-btn">Join Trip</button>
    </div>

</div>

@endsection
