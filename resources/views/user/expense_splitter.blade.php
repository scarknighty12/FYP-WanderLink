@extends('layouts.sidebar')

@section('content')

<h2 class="welcome-title">Travel Expense Splitter</h2>


<!-- Currency Conversion -->
<label class="section-title" style="margin-top: 10px;">Convert currency :</label>

<div class="dropdown-box">
    <select class="nice-dropdown">
        <option>GBP to MYR</option>
        <option>USD to MYR</option>
        <option>SGD to MYR</option>
    </select>
</div>

<p style="color:#7a7a7a; font-style:italic; margin-top:5px;">
    *Input the cost in GBP and the system will convert to MYR
</p>


<!-- Trip Name -->
<label class="section-title">Trip Name</label>
<div class="dropdown-box">
    <select class="nice-dropdown">
        <option>Select trip</option>
        <option>Snow fun in Switzerland</option>
        <option>Exploring Seoul</option>
    </select>
</div>


<!-- Category -->
<label class="section-title">Category</label>
<div class="category-buttons">
    <button class="cat-btn">Food</button>
    <button class="cat-btn">Transportation</button>
    <button class="cat-btn">Entertainment</button>
    <button class="cat-btn">Others</button>
</div>


<!-- Cost -->
<label class="section-title">Cost</label>
<br>
<input type="text" class="input-field" placeholder="GBP" readonly>
<br>

<!-- Add More -->
<button class="add-more-btn">Add More +</button>
<br>

<!-- Total Cost -->
<label class="section-title">Total cost each person should pay:</label>

<input type="text" class="input-field readonly" placeholder="RM" readonly>


@endsection
