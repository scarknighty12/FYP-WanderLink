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

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <label>Email or Username</label>
        <input type="text" name="username" placeholder="Enter Email or Username">

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter Password">

        <button type="submit" class="auth-btn">Login</button>
    </form>

    <p class="text-link">
        Don’t have an account? <a href="/register">Register</a>
    </p>
</div>

</body>
</html>
