@extends('layouts.admin-sidebar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        /* Avoid auth.css body centering on sidebar pages */
        body { display: block; height: auto; }

        /* Center the card in the main content area */
        .center-area { min-height: calc(100vh - 60px); display: flex; align-items: center; justify-content: center; }

        /* Extend auth form styles to select and textarea for consistency */
        .auth-form select, .auth-form textarea { width: 100%; padding: 12px; border-radius: 12px; border: 2px solid #C4932F; background: #fffdf5; outline: none; transition: 0.3s ease; }
        .auth-form select:focus, .auth-form textarea:focus { border-color: #E0A800; box-shadow: 0 0 5px rgba(224,168,0,0.3); }

        /* Profile photo section - centered at top */
        .profile-photo-section { text-align: center; margin-bottom: 24px; }
        .profile-photo-section label { display: block; margin-bottom: 8px; }
        .profile-photo-section input[type="file"] { margin: 0 auto; }
        .current-photo { display: flex; align-items: center; justify-content: center; gap: 12px; margin-top: 12px; }
        .profile-preview { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 3px solid #C4932F; }
        .form-actions { margin-top: 12px; }
    </style>
@endpush

@section('content')
<div class="center-area">
<div class="auth-container fade-in">
    <h1 class="auth-title">Admin Profile</h1>

    @if(session('success'))
        <p class="success-msg">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <div class="errors">
            @foreach ($errors->all() as $error)
                <p class="error-msg">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.account.settings.update') }}" method="POST" enctype="multipart/form-data" class="auth-form">
        @csrf
        @method('PATCH')

        <div class="profile-photo-section">
            <label for="profileImg">Profile Photo</label>
            @if ($user->profileImg)
                <div class="current-photo">
                    <img src="{{ asset('storage/' . $user->profileImg) }}" alt="Profile Photo" class="profile-preview">
                </div>
            @endif
            <input type="file" id="profileImg" name="profileImg" accept="image/*" style="margin-top: 12px;" >
        </div>

        <div class="form-field">
            <label for="userName">Name</label>
            <input type="text" id="userName" name="userName" value="{{ old('userName', $user->userName) }}" required>
        </div>

        <div class="form-field">
            <label for="gender">Gender</label>
            <select id="gender" name="gender">
                <option value="" {{ old('gender', $user->gender) === null ? 'selected' : '' }}>Select gender</option>
                <option value="Male" {{ old('gender', $user->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender', $user->gender) === 'Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        <div class="form-field">
            <label for="age">Age</label>
            <input type="number" id="age" name="age" value="{{ old('age', $user->age) }}" min="0" step="1">
        </div>

        <div class="form-field">
            <label for="biodata">Biodata</label>
            <textarea id="biodata" name="biodata" rows="4" maxlength="255" placeholder="Tell us a bit about yourself">{{ old('biodata', $user->biodata) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="auth-btn">Save Changes</button>
        </div>
    </form>
</div>
</div>
@endsection
