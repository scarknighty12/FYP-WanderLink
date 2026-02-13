@extends('layouts.sidebar')

@push('styles')
<style>
    .filter-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin: 10px 0 18px; }
    .filter-input { width: 100%; padding: 12px 14px; border: 2px solid #D6A646; border-radius: 14px; background: white; font-size: 1rem; }
    .filters-actions { display: flex; gap: 12px; align-items: center; margin-bottom: 20px; }
    .match-meta { margin: 4px 0; color: #555; font-size: 0.95rem; }
    .empty-state { padding: 20px; background: #fff; border: 2px dashed #D6A646; border-radius: 14px; text-align: center; color: #7a5b00; }
    .match-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; justify-content: flex-end; margin-left: auto; }
    .status-chip { display: inline-block; padding: 6px 10px; border-radius: 12px; font-size: 0.9rem; font-weight: 600; text-transform: capitalize; }
    .status-pending { background: #fff4d5; color: #8b5a00; border: 1px solid #d6a646; }
    .status-approved { background: #e7f6e7; color: #1a7f37; border: 1px solid #6ac085; }
    .status-rejected { background: #fde8e8; color: #b42318; border: 1px solid #f0b3ae; }
</style>
@endpush

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<h2 class="welcome-title">Manual Matching</h2>
<h3 class="section-title">Search for buddies</h3>

<form id="filterForm" method="GET" action="{{ route('manual.matching') }}">
    <div class="search-container">
        <div class="search-box">
            <img src="{{ asset('images/icons/search.svg') }}" alt="Search" class="search-icon">
            <input type="text" name="search" class="search-input" placeholder="Search by name..." value="{{ $filters['search'] }}">
        </div>
    </div>

    <div class="filter-grid">
        <select name="gender" class="filter-select">
            <option value="">Any gender</option>
            <option value="Male" {{ $filters['gender'] === 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ $filters['gender'] === 'Female' ? 'selected' : '' }}>Female</option>
            <option value="Other" {{ $filters['gender'] === 'Other' ? 'selected' : '' }}>Other</option>
            <option value="Prefer not to say" {{ $filters['gender'] === 'Prefer not to say' ? 'selected' : '' }}>Prefer not to say</option>
        </select>

        <input type="number" name="min_age" class="filter-input" placeholder="Min age" min="0" value="{{ $filters['min_age'] }}">
        <input type="number" name="max_age" class="filter-input" placeholder="Max age" min="0" value="{{ $filters['max_age'] }}">
    </div>

    <div class="filters-actions">
        <button type="submit" class="connect-btn">Search</button>
        <a href="{{ route('manual.matching') }}" class="itinerary-link">Clear filters</a>
    </div>
</form>

<h3 class="section-title">Matches</h3>

<div id="matchesContainer">
    @include('user.partials._match_cards', ['emptyMessage' => 'No buddies found. Try broadening your filters.'])
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        const matchesContainer = document.getElementById('matchesContainer');
        const inputs = filterForm.querySelectorAll('input, select');

        let debounceTimer;

        const fetchMatches = () => {
            const formData = new FormData(filterForm);
            const params = new URLSearchParams(formData).toString();
            const url = `${filterForm.action}?${params}`;

            // Add loading state
            matchesContainer.style.opacity = '0.5';
            matchesContainer.style.pointerEvents = 'none';

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                matchesContainer.innerHTML = html;
                matchesContainer.style.opacity = '1';
                matchesContainer.style.pointerEvents = 'auto';
            })
            .catch(error => {
                console.error('Error fetching matches:', error);
                matchesContainer.style.opacity = '1';
                matchesContainer.style.pointerEvents = 'auto';
            });
        };

        inputs.forEach(input => {
            const eventType = input.tagName === 'SELECT' ? 'change' : 'input';
            input.addEventListener(eventType, () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(fetchMatches, 500);
            });
        });
    });
</script>
@endpush
