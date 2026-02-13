@extends('layouts.sidebar')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
<style>
    body { display: block; height: auto; }

    .center-area {
        min-height: calc(100vh - 60px);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .auth-form select,
    .auth-form textarea {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        border: 2px solid #C4932F;
        background: #fffdf5;
        outline: none;
        transition: 0.3s ease;
    }

    .auth-form select:focus,
    .auth-form textarea:focus {
        border-color: #E0A800;
        box-shadow: 0 0 5px rgba(224,168,0,0.3);
    }

    .profile-photo-section {
        text-align: center;
        margin-bottom: 24px;
    }

    .profile-preview {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #C4932F;
        margin-top: 12px;
    }

    .form-actions {
        margin-top: 16px;
    }
</style>
@endpush

@section('content')
<div class="center-area">
<div class="auth-container fade-in">

    <h1 class="auth-title">User Profile</h1>

    {{-- Success message --}}
    @if(session('success'))
        <p class="success-msg">{{ session('success') }}</p>
    @endif

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="errors">
            @foreach ($errors->all() as $error)
                <p class="error-msg">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- ================= UPDATE PROFILE FORM ================= --}}
    <form action="{{ route('account.settings.update') }}"
          method="POST"
          enctype="multipart/form-data"
          class="auth-form">

        @csrf
        @method('PATCH')

        {{-- Profile Photo --}}
        <div class="profile-photo-section">
            <label for="profileImg">Profile Photo</label>

            @if ($user->profileImg)
                <img src="{{ asset('storage/' . $user->profileImg) }}"
                     class="profile-preview"
                     alt="Profile Photo">
            @endif

            <input type="file"
                   id="profileImg"
                   name="profileImg"
                   accept="image/*"
                   style="margin-top: 12px;">
        </div>

        {{-- Name --}}
        <div class="form-field">
            <label for="userName">Name</label>
            <input type="text"
                   id="userName"
                   name="userName"
                   value="{{ old('userName', $user->userName) }}"
                   required>
        </div>

        {{-- Travel Preference --}}
        <div class="form-field">
            <label for="travelPreference">Travel Preference</label>
            <input type="text"
                   id="travelPreference"
                   name="travelPreference"
                   value="{{ old('travelPreference', $user->travelPreference) }}"
                   placeholder="e.g. Solo travel, group tours">
        </div>

        {{-- Gender --}}
        <div class="form-field">
            <label for="gender">Gender</label>
            <select id="gender" name="gender">
                <option value="">Select gender</option>
                <option value="Male" {{ old('gender', $user->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender', $user->gender) === 'Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        {{-- Age --}}
        <div class="form-field">
            <label for="age">Age</label>
            <input type="number"
                   id="age"
                   name="age"
                   min="0"
                   value="{{ old('age', $user->age) }}">
        </div>

        {{-- Biodata --}}
        <div class="form-field">
            <label for="biodata">Biodata</label>
            <textarea id="biodata"
                      name="biodata"
                      rows="4"
                      maxlength="255"
                      placeholder="Tell us about yourself">{{ old('biodata', $user->biodata) }}</textarea>
        </div>

        {{-- Emergency Contacts --}}
        <div style="margin-top: 1.5rem; padding: 1rem; background: #FFF9E6; border-radius: 12px; border: 2px solid #D1A24A;">
            <p style="margin: 0; font-weight: 500;">
                Emergency Contacts:
                <a href="{{ route('emergency.contacts.index') }}"
                   style="color: #C4932F; text-decoration: underline; font-weight: 600;">
                    Manage Contacts
                </a>
            </p>
        </div>

        {{-- Save --}}
        <div class="form-actions">
            <button type="submit" class="auth-btn">Save Changes</button>
        </div>
    </form>

    {{-- ================= DELETE ACCOUNT FORM ================= --}}
    <div style="margin-top: 2rem; padding: 1.5rem; background: #FFF0F0; border-radius: 12px; border: 2px solid #DC2626;">
        <h3 style="margin-bottom: 0.75rem; color: #DC2626;">Delete Account</h3>
        <p style="font-size: 0.9rem;">
            Once you delete your account, there is no going back.
        </p>

        <form action="{{ route('account.settings.destroy') }}" method="POST">
            @csrf
            @method('DELETE')

            <label for="delete_password">Confirm Password</label>
            <input type="password"
                   id="delete_password"
                   name="password"
                   required
                   style="width:100%; padding:10px; border-radius:10px; border:2px solid #DC2626; margin-bottom:10px;">

            <button type="submit"
                    class="auth-btn"
                    style="background:#DC2626; border-color:#DC2626;">
                Delete Account
            </button>
        </form>
    </div>

</div>
</div>
@endsection
