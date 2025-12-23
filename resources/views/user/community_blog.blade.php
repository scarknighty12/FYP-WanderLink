@extends('layouts.sidebar')

@section('content')

<h2 class="welcome-title">Community Blog</h2>

<!-- Blog Card -->
<div class="blog-card">

    <div class="blog-header">
        <div class="blog-avatar">
            <img src="{{ asset('images/profile/anna.png') }}">
        </div>
        <div>
            <h3 class="blog-author">Sarah Lily</h3>
            <p class="blog-title">What to bring to Vietnam</p>
        </div>
    </div>

    <p class="blog-content">
        I’m going to Vietnam this Saturday and I’m not sure what to prepare for this trip.
        Should I bring my umbrella? Is it raining season there? Please help.
    </p>

    <div class="blog-footer">
        <div class="reaction-container">
            <img src="{{ asset('images/icons/thumbs_up.svg') }}" class="thumb-icon thumb-up">
            <img src="{{ asset('images/icons/thumbs_down.svg') }}" class="thumb-icon thumb-down">
        </div>

        <p class="blog-time">12 June 2025, 2:35pm</p>
    </div>

    <input type="text" class="comment-box" placeholder="Add a comment...">

    <div class="comment-section">
        <div class="comment-avatar">
            <img src="{{ asset('images/profile/roger.png') }}">
        </div>
        <p><strong>Taylor Wright</strong><br>You should definitely bring one!</p>
    </div>

    <button class="report-btn">Report Blog</button>

</div>


<!-- Floating Add Button -->
<a href="{{ route('blog.create') }}" class="add-post-btn">
    <img src="{{ asset('images/icons/plus.svg') }}" alt="Add">
</a>

@endsection
