<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WanderLink</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="auth-container fade-in">
    <h1 class="auth-title">Login</h1>

    @if(session('error'))
        <p class="error-msg">{{ session('error') }}</p>
    @endif

    @if(session('success'))
        <p class="success-msg">{{ session('success') }}</p>
    @endif

    <!-- Validation errors -->
    @if($errors->any())
        <div class="errors">
            @foreach($errors->all() as $error)
                <p class="error-msg">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.submit') }}" method="POST" class="auth-form">
        @csrf

        <div class="form-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" placeholder="Enter Email" value="{{ old('email') }}" required>
        </div>

        <div class="form-field">
            <label for="password">Password</label>
            <div class="input-group">
                <input id="password" type="password" name="password" placeholder="Enter Password" required>
                <button type="button" class="toggle-password" aria-label="Show or hide password">Show</button>
            </div>
        </div>

        <div class="form-field remember-row">
            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label for="remember">Remember me</label>
        </div>

        <button type="submit" class="auth-btn">Login</button>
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
        Don't have an account? <a href="/register">Register</a>
    </p>
</div>

</body>
</html>
