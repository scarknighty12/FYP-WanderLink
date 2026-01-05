<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - WanderLink</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="auth-container fade-in">
    <h1 class="auth-title">Create Account</h1>

    @if(session('error'))
        <p class="error-msg">{{ session('error') }}</p>
    @endif

    @if(session('success'))
        <p class="success-msg">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div class="errors">
            @foreach($errors->all() as $error)
                <p class="error-msg">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.submit') }}" method="POST" class="auth-form">
        @csrf

        <div class="form-field">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" placeholder="Enter Name" value="{{ old('name') }}" required>
            @error('name')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" placeholder="Enter Email Address" value="{{ old('email') }}" required>
            @error('email')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="contact">Contact Info</label>
            <input id="contact" type="text" name="contact" placeholder="Enter Contact Info" value="{{ old('contact') }}">
            @error('contact')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="password">Password</label>
            <div class="input-group">
                <input id="password" type="password" name="password" placeholder="Enter Password (min 8 characters)" required>
                <button type="button" class="toggle-password" aria-label="Show or hide password">Show</button>
            </div>
            @error('password')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="auth-btn">Register</button>
    </form>

    <script>
        const toggleBtn = document.querySelector('.toggle-password');
        const passwordInput = document.querySelector('#password');

        toggleBtn.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            toggleBtn.textContent = isHidden ? 'Hide' : 'Show';
        });
    </script>

    <p class="text-link">
        Already have an account? <a href="/login">Login</a>
    </p>
</div>

</body>
</html>
