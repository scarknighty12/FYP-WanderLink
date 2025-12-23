<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WanderLink - User Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/utils/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/utils/base.css') }}">
    <script defer src="{{ asset('js/sidebar.js') }}"></script>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">

    <!-- TOP SECTION -->
    <div class="sidebar-top">
        <div class="logo-container">
            <img src="{{ asset('images/wanderlink_logo.png') }}" class="logo" id="sidebarLogo">
        </div>
        <button id="toggleSidebar" class="toggle-btn">☰</button>
    </div>

    <!-- MENU -->
    <nav class="sidebar-menu">
        <a href="{{ route('user.home') }}" class="menu-item active">
            <img src="{{ asset('images/icons/home.svg') }}" class="menu-icon">
            <span>Home</span>
        </a>

        <div class="menu-group">
            <a href="#" class="menu-item dropdown-toggle">
                <img src="{{ asset('images/icons/buddy.svg') }}" class="menu-icon">
                <span>Buddy Matching</span></a>
            <div class="submenu">
                <a href="{{ route('manual.matching') }}" class="submenu-item">Manual Matching</a>
                <a href="{{ route('automatic.matching') }}" class="submenu-item">Automatic Matching</a>
            </div>
        </div>

        <a href="{{ route('create.itinerary') }}" class="menu-item"><img src="{{ asset('images/icons/itinerary.png') }}" class="menu-icon"><span>Create Itinerary</span></a>
        <a href="{{ route('my.trips') }}" class="menu-item"><img src="{{ asset('images/icons/trip.svg') }}" class="menu-icon"><span>My Trips</span></a>
        <a href="{{ route('messages') }}" class="menu-item"><img src="{{ asset('images/icons/message.svg') }}" class="menu-icon"><span>Messages</span></a>
        <a href="{{ route('expense.splitter') }}" class="menu-item"><img src="{{ asset('images/icons/expense.svg') }}" class="menu-icon"><span>Expense Splitter</span></a>
        <a href="{{ route('community.blog') }}" class="menu-item"><img src="{{ asset('images/icons/blog.svg') }}" class="menu-icon"><span>Community Blog</span></a>
        <a href="{{ route('sos.button') }}" class="menu-item"><img src="{{ asset('images/icons/sos_button.svg') }}" class="menu-icon"><span>SOS Button</span></a>
        <a href="#" class="menu-item"><img src="{{ asset('images/icons/settings.svg') }}" class="menu-icon"><span>Account Settings</span></a>
        <a href="/logout" class="menu-item"><img src="{{ asset('images/icons/logout.svg') }}" class="menu-icon"><span>Logout</span></a>
    </nav>
</aside>

<!-- MAIN CONTENT -->
<main class="main-content" id="mainContent">
    <div class="content-area">
        @yield('content')
    </div>
</main>

</body>
</html>
