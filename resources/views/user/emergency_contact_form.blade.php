@extends('layouts.sidebar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        body {
            display: block;
            height: auto;
        }

        .content-area {
            min-height: calc(100vh - 60px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 1rem;
            color: #C4932F;
            text-decoration: none;
            font-weight: 500;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        /* ---------- Dropdown styling (relationship only) ---------- */
        .relationship-field {
            position: relative;
        }

        .relationship-field select {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 2px solid #C4932F;
            background-color: #fffdf5;
            font-size: 1rem;
            color: #3A2A00;
            font-weight: 500;
            appearance: none;
            cursor: pointer;
        }

        .relationship-field select:focus {
            outline: none;
            border-color: #a37829;
            box-shadow: 0 0 0 2px rgba(196, 147, 47, 0.2);
        }

        .relationship-field select option {
            color: #3A2A00;
            background: #fff;
        }

        .relationship-field::after {
            content: "▾";
            position: absolute;
            right: 14px;
            top: 70%;
            transform: translateY(-50%);
            pointer-events: none;
            color: #C4932F;
            font-size: 2rem;
        }
    </style>
@endpush

@section('content')
<div class="content-area">
    <div class="auth-container fade-in">
        <a href="{{ route('emergency.contacts.index') }}" class="back-link">
            ← Back to Contacts
        </a>

        <h1 class="auth-title">
            {{ $contact ? 'Edit Emergency Contact' : 'Add Emergency Contact' }}
        </h1>

        @if ($errors->any())
            <div class="errors"
                 style="background: #f8d7da; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                @foreach ($errors->all() as $error)
                    <p style="color: #721c24; margin: 0.25rem 0;">
                        {{ $error }}
                    </p>
                @endforeach
            </div>
        @endif

        <form action="{{ $contact ? route('emergency.contacts.update', $contact) : route('emergency.contacts.store') }}"
              method="POST"
              class="auth-form">
            @csrf
            @if ($contact)
                @method('PATCH')
            @endif

            <div class="form-field">
                <label for="name">Contact Name</label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $contact?->name) }}"
                       required
                       placeholder="Enter contact name">
            </div>

            <div class="form-field">
                <label for="phone">Phone Number</label>
                <input type="tel"
                       id="phone"
                       name="phone"
                       value="{{ old('phone', $contact?->phone) }}"
                       required
                       placeholder="e.g., +1234567890">
            </div>

            <div class="form-field">
                <label for="email">Email Address</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email', $contact?->email) }}"
                       required
                       placeholder="e.g., contact@example.com">
            </div>

            <div class="form-field relationship-field">
                <label for="relationship">Relationship</label>
                <select id="relationship"
                        name="relationship"
                        required>
                    <option value="">Select relationship</option>
                    @foreach ($relationships as $relationship)
                        <option value="{{ $relationship }}"
                            {{ old('relationship', $contact?->relationship) === $relationship ? 'selected' : '' }}>
                            {{ $relationship }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-actions" style="margin-top: 1.5rem;">
                <button type="submit" class="auth-btn">
                    {{ $contact ? 'Update Contact' : 'Save Contact' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
