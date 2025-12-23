@extends('layouts.sidebar')

@section('content')

<h2 class="welcome-title">Emergency Button</h2>

<p class="section-title" style="margin-top:10px;">
    Feel unsafe? <strong>Tap the button below</strong> to alert your emergency contact
</p>

<p style="color:#555; margin-top:4px;">
    Not your emergency contact anymore? 
    <a href="{{ route('sos.add.contact') }}" style="text-decoration: underline; color:#333;">
        Update your emergency contact
    </a>
</p>

<!-- SOS BUTTON -->
<div class="sos-container">
    <button class="sos-button">SOS</button>
</div>

<!-- Add new contact -->
<a href="{{ route('sos.add.contact') }}" class="add-emergency-btn">Add New Emergency Contact</a>

@endsection
