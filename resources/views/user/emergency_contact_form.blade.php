@extends('layouts.sidebar')

@section('content')

<h2 class="welcome-title">Add Emergency Contact</h2>

<!-- Contact Name -->
<label class="section-title" style="margin-top:15px;">Contact Name</label>
<br>
<input type="text" class="input-field" placeholder="Enter contact name">
<br>

<!-- Relationship -->
<label class="section-title">Relationship</label>

<div class="dropdown-box">
    <select class="nice-dropdown">
        <option>Select relationship</option>
        <option>Mother</option>
        <option>Father</option>
        <option>Sibling</option>
        <option>Cousin</option>
        <option>Spouse</option>
        <option>Others</option>
    </select>
</div>

<!-- Contact Email -->
<label class="section-title">Contact Email</label>
<br>
<input type="email" class="input-field" placeholder="Enter contact email">
<br>

<!-- Save Button -->
<button class="save-contact-btn">Save Contact</button>

@endsection
