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

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <label>Name</label>
        <input type="text" name="name" placeholder="Enter Name">

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter Email Address">

        <label>Contact Info</label>
        <input type="text" name="contact" placeholder="Enter Contact Info">

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter Password">

        <button type="submit" class="auth-btn">Register</button>
    </form>

    <p class="text-link">
        Already have an account? <a href="/login">Login</a>
    </p>
</div>

</body>
</html>
