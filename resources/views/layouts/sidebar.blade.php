<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WanderLink - User Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/utils/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/utils/base.css') }}">
    @stack('styles')
    <script defer src="{{ asset('js/sidebar.js') }}"></script>
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/utils/notifications.css') }}">
    @endpush
    @push('scripts')
        <script src="{{ asset('js/notifications.js') }}" defer></script>
    @endpush
    @stack('scripts')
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
        <a href="{{ route('user.home') }}" class="menu-item {{ request()->routeIs('user.home') ? 'active' : '' }}">
            <img src="{{ asset('images/icons/home.svg') }}" class="menu-icon">
            <span>Home</span>
        </a>

        <div class="menu-group {{ request()->routeIs('manual.matching', 'automatic.matching', 'buddy.requests', 'user.friends') ? 'active' : '' }}">
            <a href="#" class="menu-item dropdown-toggle">
                <img src="{{ asset('images/icons/buddy.svg') }}" class="menu-icon">
                <span>Buddy Matching</span></a>
            <div class="submenu">
                <a href="{{ route('manual.matching') }}" class="submenu-item {{ request()->routeIs('manual.matching') ? 'active' : '' }}">Manual Matching</a>
                <a href="{{ route('automatic.matching') }}" class="submenu-item {{ request()->routeIs('automatic.matching') ? 'active' : '' }}">Automatic Matching</a>
                <a href="{{ route('user.friends') }}" class="submenu-item {{ request()->routeIs('user.friends') ? 'active' : '' }}">My Friends</a>
                <a href="{{ route('buddy.requests') }}" class="submenu-item {{ request()->routeIs('buddy.requests') ? 'active' : '' }}">Buddy Requests</a>
            </div>
        </div>

        <a href="{{ route('create.itinerary') }}" class="menu-item {{ request()->routeIs('create.itinerary') ? 'active' : '' }}"><img src="{{ asset('images/icons/itinerary.png') }}" class="menu-icon"><span>Create Itinerary</span></a>
        <a href="{{ route('my.trips') }}" class="menu-item {{ request()->routeIs('my.trips') ? 'active' : '' }}"><img src="{{ asset('images/icons/trip.svg') }}" class="menu-icon"><span>My Trips</span></a>
        <a href="{{ route('messages.index') }}" class="menu-item {{ request()->routeIs('messages.*') ? 'active' : '' }}"><img src="{{ asset('images/icons/message.svg') }}" class="menu-icon"><span>Messages</span></a>

        <div class="menu-group {{ request()->routeIs('expense.splitter', 'expense.history', 'expense.breakdown') ? 'active' : '' }}">
            <a href="#" class="menu-item dropdown-toggle">
                <img src="{{ asset('images/icons/expense.svg') }}" class="menu-icon">
                <span>Expenses</span></a>
            <div class="submenu">
                <a href="{{ route('expense.splitter') }}" class="submenu-item {{ request()->routeIs('expense.splitter') ? 'active' : '' }}">Add Expenses</a>
                <a href="{{ route('expense.history') }}" class="submenu-item {{ request()->routeIs('expense.history') ? 'active' : '' }}">Expense History</a>
            </div>
        </div>
        <a href="{{ route('community.blog') }}" class="menu-item {{ request()->routeIs('community.blog') ? 'active' : '' }}"><img src="{{ asset('images/icons/blog.svg') }}" class="menu-icon"><span>Community Blog</span></a>
        <a href="{{ route('announcements.index') }}" class="menu-item {{ request()->routeIs('announcements.*') ? 'active' : '' }}"><img src="{{ asset('images/icons/message.svg') }}" class="menu-icon"><span>Announcements</span></a>
        <a href="{{ route('sos.button') }}" class="menu-item {{ request()->routeIs('sos.button') ? 'active' : '' }}"><img src="{{ asset('images/icons/sos_button.svg') }}" class="menu-icon"><span>SOS Button</span></a>
        <a href="{{ route('account.settings') }}" class="menu-item {{ request()->routeIs('account.settings') ? 'active' : '' }}"><img src="{{ asset('images/icons/settings.svg') }}" class="menu-icon"><span>User Profile</span></a>
        <a href="{{ route('logout') }}" class="menu-item logout-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <img src="{{ asset('images/icons/logout.svg') }}" class="menu-icon">
            <span>Logout</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </nav>

    <style>
        .logout-item {
            margin-top: 1rem;
            padding: 0.875rem 1rem;
        }
    </style>
    </nav>
</aside>

<!-- MAIN CONTENT -->
<main class="main-content" id="mainContent">
    <!-- Top Header Bar -->
    <header class="page-header" id="globalPageHeader">
        @yield('page-header')
    </header>

    <div class="content-area">
        @yield('content')
    </div>
</main>

</body>
</html>
