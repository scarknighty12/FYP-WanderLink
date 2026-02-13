@extends('layouts.sidebar')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/user/create-itinerary.css') }}">
@endpush

@section('content')
<div class="itinerary-shell">
    <div class="page-header">
        <div>
            <div class="section-tag">Itinerary builder</div>
            <h2 class="welcome-title">{{ $itinerary ? 'Edit Itinerary' : 'Create Itinerary' }}</h2>
            <p class="page-subtitle">{{ $itinerary ? 'Update your trip details and itinerary.' : 'Set your dates, style, and daily stops in one clean flow.' }}</p>
        </div>
        <div class="header-meta">
            <span class="status-dot"></span>
            <span class="inline-note">{{ $itinerary ? 'Editing mode' : 'Draft • Autosave on submit' }}</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-box">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-box alert-error">
            <strong>Heads up:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $itinerary ? route('itineraries.update', $itinerary) : route('itineraries.store') }}" method="POST" class="itinerary-form" enctype="multipart/form-data">
        @if($itinerary)
            @method('PUT')
        @endif
        @csrf

        <div class="section-card">
            <div class="section-header">
                <div class="section-heading">
                    <span class="section-tag">01</span>
                    <div>
                        <h3 class="section-title">Trip Basics</h3>
                        <span class="inline-note">Lock in your dates and give the trip a name.</span>
                    </div>
                </div>
                <span class="pill ghost">Required</span>
            </div>

            <div class="field-grid">
                <div>
                    <div class="label-row">
                        <label for="departure_date" class="section-subtitle">Departure Date</label>
                    </div>
                    <input id="departure_date" type="date" name="departure_date" class="input-box" value="{{ old('departure_date', $itinerary?->departure_date?->format('Y-m-d')) }}" required>
                </div>

                <div>
                    <div class="label-row">
                        <label for="end_date" class="section-subtitle">End Date</label>
                    </div>
                    <input id="end_date" type="date" name="end_date" class="input-box" value="{{ old('end_date', $itinerary?->end_date?->format('Y-m-d')) }}" required>
                </div>

                <div>
                    <div class="label-row">
                        <label for="trip_name" class="section-subtitle">Trip Name</label>
                    </div>
                    <input id="trip_name" type="text" name="trip_name" class="input-box" placeholder="eg. Travel like a local Vietnamese" value="{{ old('trip_name', $itinerary?->trip_name) }}" required>
                </div>

                <div>
                    <div class="label-row">
                        <label for="continent" class="section-subtitle">Continent</label>
                        <span class="sub-label">Select where you are heading</span>
                    </div>
                    <select id="continent" name="continent" class="input-box" required>
                        <option value="" disabled {{ old('continent', $itinerary?->continent) ? '' : 'selected' }}>Choose a continent</option>
                        @foreach($continentOptions as $continent)
                            <option value="{{ $continent }}" {{ old('continent', $itinerary?->continent) === $continent ? 'selected' : '' }}>{{ $continent }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="field-grid">
                <div style="grid-column: 1 / -1;">
                    <div class="label-row">
                        <label for="trip_description" class="section-subtitle">Trip Description</label>
                        <span class="sub-label">Share the vibe and highlights</span>
                    </div>
                    <textarea id="trip_description" name="trip_description" class="textarea-box" placeholder="Give your trip an interesting description..." rows="4">{{ old('trip_description', $itinerary?->trip_description) }}</textarea>
                </div>
            </div>

            <div class="field-grid">
                <div style="grid-column: 1 / -1;">
                    <div class="label-row">
                        <label for="thumbnail" class="section-subtitle">Trip Thumbnail</label>
                        <span class="sub-label">Add a cover image for your itinerary</span>
                    </div>
                    @if($itinerary && $itinerary->thumbnail)
                        <div style="margin-bottom: 8px;">
                            <img src="{{ asset('storage/' . $itinerary->thumbnail) }}" alt="Current thumbnail" style="max-width: 200px; border-radius: 8px;">
                            <p class="sub-label" style="margin-top: 4px;">Current thumbnail</p>
                        </div>
                    @endif
                    <input id="thumbnail" type="file" name="thumbnail" class="input-box" accept="image/jpeg,image/jpg,image/png,image/webp">
                </div>
            </div>
        </div>

        <div class="section-card">
            <div class="section-header">
                <div class="section-heading">
                    <span class="section-tag">02</span>
                    <div>
                        <h3 class="section-title">Preferences & Rules</h3>
                        <span class="inline-note">Align who can join and your travel style.</span>
                    </div>
                </div>
                <span class="pill soft">Optional notes</span>
            </div>

            <p class="helper-text">Open for</p>
            <div class="pill-options">
                @foreach($preferenceOptions as $key => $label)
                    <div class="pill-option">
                        <input type="checkbox" id="pref-{{ $key }}" name="open_for[]" value="{{ $key }}" {{ in_array($key, old('open_for', $itinerary?->open_for ?? [])) ? 'checked' : '' }}>
                        <label for="pref-{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
            </div>

            <p class="helper-text">Travel style</p>
            <div class="pill-options">
                @foreach($travelStyles as $key => $label)
                    <div class="pill-option">
                        <input type="radio" id="style-{{ $key }}" name="travel_style" value="{{ $key }}" {{ old('travel_style', $itinerary?->travel_style) === $key ? 'checked' : '' }} required>
                        <label for="style-{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
            </div>

            <div class="label-row">
                <label for="rules" class="section-subtitle">Rules</label>
                <span class="sub-label">Set expectations for the group</span>
            </div>
            <textarea id="rules" name="rules" class="textarea-box" placeholder="Write a short list of rules for your trip" rows="4">{{ old('rules', $itinerary?->rules) }}</textarea>
        </div>

        <div class="section-card">
            <div class="section-header">
                <div class="section-heading">
                    <span class="section-tag">03</span>
                    <div>
                        <h3 class="section-title">Destinations</h3>
                        <span class="inline-note">Add a headline destination and notes for each day.</span>
                    </div>
                </div>
                <div class="day-actions">
                    <button type="button" class="ghost-btn" data-add-day>Add day +</button>
                </div>
            </div>

            @php
                $days = old('days',
                    $itinerary && $itinerary->days->isNotEmpty()
                        ? $itinerary->days->map(fn($day) => ['destination' => $day->destination, 'notes' => $day->notes])->toArray()
                        : [['destination' => '', 'notes' => '']]
                );
            @endphp
            <div id="daysWrapper" data-days>
                @foreach($days as $index => $day)
                    <div class="day-block" data-day-block>
                        <div class="day-title">
                            <span data-day-number>Day {{ $loop->iteration }}</span>
                            <button type="button" class="ghost-btn remove-btn" data-remove-day {{ $loop->count === 1 ? 'hidden' : '' }}>Remove</button>
                        </div>

                        <label for="destination-{{ $loop->iteration }}" class="section-subtitle">Destination</label>
                        <input id="destination-{{ $loop->iteration }}" type="text" name="days[{{ $index }}][destination]" class="input-box" placeholder="Enter your destination" value="{{ $day['destination'] ?? '' }}" required data-destination>

                        <label for="notes-{{ $loop->iteration }}" class="section-subtitle">Notes</label>
                        <textarea id="notes-{{ $loop->iteration }}" name="days[{{ $index }}][notes]" class="textarea-box" placeholder="List the activities for this day" rows="3" data-notes>{{ $day['notes'] ?? '' }}</textarea>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="done-btn">{{ $itinerary ? 'Update itinerary' : 'Save itinerary' }}</button>
        </div>
    </form>
</div>

<template id="day-template">
    <div class="day-block" data-day-block>
        <div class="day-title">
            <span data-day-number>Day X</span>
            <button type="button" class="ghost-btn remove-btn" data-remove-day>Remove</button>
        </div>

        <label class="section-subtitle">Destination</label>
        <input type="text" class="input-box" placeholder="Enter your destination" required data-destination>

        <label class="section-subtitle">Notes</label>
        <textarea class="textarea-box" placeholder="List the activities for this day" rows="3" data-notes></textarea>
    </div>
</template>
@endsection

@push('scripts')
<script>
window.addEventListener('DOMContentLoaded', () => {
    const daysWrapper = document.querySelector('[data-days]');
    const addDayBtn = document.querySelector('[data-add-day]');
    const template = document.getElementById('day-template');

    const renumberDays = () => {
        if (!daysWrapper) return;
        const blocks = Array.from(daysWrapper.querySelectorAll('[data-day-block]'));
        blocks.forEach((block, index) => {
            const dayNumber = index + 1;
            block.querySelector('[data-day-number]').textContent = `Day ${dayNumber}`;

            const destinationInput = block.querySelector('[data-destination]');
            const notesInput = block.querySelector('[data-notes]');

            destinationInput.name = `days[${index}][destination]`;
            destinationInput.id = `destination-${dayNumber}`;
            notesInput.name = `days[${index}][notes]`;
            notesInput.id = `notes-${dayNumber}`;

            const removeBtn = block.querySelector('[data-remove-day]');
            if (removeBtn) {
                removeBtn.hidden = blocks.length === 1;
            }
        });
    };

    addDayBtn?.addEventListener('click', () => {
        if (!template || !daysWrapper) return;
        const clone = template.content.cloneNode(true);
        daysWrapper.appendChild(clone);
        renumberDays();
    });

    daysWrapper?.addEventListener('click', (event) => {
        const target = event.target.closest('[data-remove-day]');
        if (!target) return;
        target.closest('[data-day-block]')?.remove();
        renumberDays();
    });

    renumberDays();
});
</script>
@endpush
