@extends('layouts.sidebar')

@section('content')

<h2 class="welcome-title">Create Itinerary</h2>


<!-- =============================
     SECTION 1 — BASIC TRIP INFO
============================== -->

<h3 class="section-title">Departure Date</h3>
<input type="date" class="input-box">

<h3 class="section-title">End Date</h3>
<input type="date" class="input-box">

<h3 class="section-title">Trip Name</h3>
<input type="text" class="input-box" placeholder="eg. Travel like a local Vietnamese">

<h3 class="section-title">Trip Description</h3>
<textarea class="textarea-box" placeholder="Give your trip an interesting description..."></textarea>



<!-- ==========================================
     SECTION 2 — PREFERENCES & TRAVEL STYLE
=========================================== -->

<h3 class="section-title">Trip Preference Categorisation</h3>
<p class="sub-label">Open for:</p>

<div class="option-grid">
    <button class="option-btn">Women only</button>
    <button class="option-btn">18 and above travellers</button>
    <button class="option-btn">Low budget travellers</button>
</div>

<h3 class="section-title">Travel Style</h3>

<div class="option-grid">
    <button class="option-btn">Luxury</button>
    <button class="option-btn">Casual</button>
    <button class="option-btn">Budget</button>
</div>

<h3 class="section-title">Rules</h3>
<p class="sub-label">Write a short list of rules for your trip</p>
<textarea class="textarea-box"></textarea>



<!-- =============================
     SECTION 3 — DESTINATIONS
============================== -->

<h3 class="section-title">Continent</h3>

<select class="input-box">
    <option disabled selected>Select the continent of your destination</option>
    <option>America</option>
    <option>Europe</option>
    <option>Asia</option>
</select>


<h3 class="section-title">DAY 1</h3>

<h4>Destination 1</h4>
<input type="text" class="input-box" placeholder="Enter your destination">

<h4>Notes</h4>
<p class="sub-label">List down the activities that will be conducted in Day 1</p>
<textarea class="textarea-box" placeholder=""></textarea>

<button class="add-more-btn" id="addMoreBtn">Add More +</button>



<!-- Container for dynamically added days -->
<div id="extraDays"></div>


<button class="done-btn">Done</button>


@endsection

@section('scripts')
<script>
let dayCount = 1;

document.getElementById('addMoreBtn').addEventListener('click', () => {
    dayCount++;

    const container = document.getElementById('extraDays');

    container.insertAdjacentHTML('beforeend', `
        <div class="day-block">
            <h3 class="section-title">DAY ${dayCount}</h3>

            <h4>Destination ${dayCount}</h4>
            <input type="text" class="input-box" placeholder="Enter your destination">

            <h4>Notes</h4>
            <textarea class="textarea-box" placeholder="List activities for Day ${dayCount}"></textarea>
        </div>
    `);
});
</script>
@endsection
