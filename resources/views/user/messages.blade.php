@extends('layouts.sidebar')

@section('content')

<div class="message-header">
    <div class="message-user">
        <div class="avatar">
            <img src="{{ asset('images/profile/anna.png') }}" alt="Avatar">
        </div>
        <h3>Sarah Johnson</h3>
    </div>

    <a href="{{ route('create.itinerary') }}" class="create-itinerary-btn">
        Create itinerary
    </a>
</div>

<p class="chat-date">Sunday, 23 March 2025</p>

<!-- Incoming Message -->
<div class="chat-row left">
    <div class="chat-bubble">
        Hello! It’s so nice to meet you! :)
    </div>
</div>
<p class="chat-time-left">9:18pm</p>

<!-- Outgoing Message -->
<div class="chat-row right">
    <div class="chat-bubble my-bubble">
        It’s nice to meet you too, Sarah!
    </div>
</div>
<p class="chat-time-right">10:12pm</p>

<!-- Message Input Area -->
<div class="message-input-wrapper">
    <textarea class="message-box" placeholder="Type your message..."></textarea>

    <button class="send-icon-btn">
        <img src="{{ asset('images/icons/send.svg') }}" class="send-icon">
    </button>
</div>

@endsection
