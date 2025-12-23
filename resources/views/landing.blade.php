<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WanderLink | Connecting Travelers</title>

    <!-- Import Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>
    <div class="landing-container">
        <header class="header">
            <img src="{{ asset('images/wanderlink_logo.png') }}" alt="WanderLink Logo" class="logo">
            <h1 class="main-title">Welcome to <span>WanderLink</span>!</h1>
            <p class="tagline">Connecting Travelers, Creating Journeys</p>
        </header>

        <div class="buttons">
            <a href="/register" class="btn register-btn">Register</a>
            <a href="/login" class="btn login-btn">Login</a>
        </div>

        <section class="about">
            <h2>Why Use WanderLink?</h2>
            <p>
                WanderLink helps you connect with fellow travelers who share your destinations and interests.  
                Plan your trips together, split expenses easily, and make lifelong travel memories — all in one place.
            </p>

            <div class="features">
                <div class="feature-card">
                    <h3>🤝 Find Travel Buddies</h3>
                    <p>Connect with travelers heading to the same destination or sharing similar travel styles.</p>
                </div>
                <div class="feature-card">
                    <h3>📅 Smart Trip Planning</h3>
                    <p>Create and manage your itineraries collaboratively and save them to your devices.</p>
                </div>
                <div class="feature-card">
                    <h3>💰 Split Expenses Easily</h3>
                    <p>Track shared costs and balance payments automatically for a stress-free journey.</p>
                </div>
            </div>
        </section>

        <footer class="footer">
            <p>© 2025 WanderLink. All Rights Reserved.</p>
        </footer>
    </div>
</body>
</html>
