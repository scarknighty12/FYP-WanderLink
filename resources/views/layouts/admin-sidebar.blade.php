<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WanderLink - Admin Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/utils/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/utils/base.css') }}">
    @stack('styles')
    <script defer src="{{ asset('js/sidebar.js') }}"></script>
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

    <!-- Admin Badge -->
    <div style="padding: 0.75rem 1rem; margin: 0.5rem 1rem; background: linear-gradient(135deg, #C4932F 0%, #a37829 100%); border-radius: 8px; text-align: center;">
        <span style="color: white; font-weight: 600; font-size: 0.85rem;">ADMIN PANEL</span>
    </div>

    <!-- MENU -->
    <nav class="sidebar-menu">
        <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <img src="{{ asset('images/icons/home.svg') }}" class="menu-icon">
            <span>Home</span>
        </a>

        <a href="{{ route('admin.stats') }}" class="menu-item {{ request()->routeIs('admin.stats') ? 'active' : '' }}">
            <img src="{{ asset('images/icons/search.svg') }}" class="menu-icon">
            <span>View Stats</span>
        </a>

        <a href="{{ route('admin.reported.users') }}" class="menu-item {{ request()->routeIs('admin.reported.users') ? 'active' : '' }}">
            <img src="{{ asset('images/icons/buddy.svg') }}" class="menu-icon">
            <span>Monitor Reported Users</span>
        </a>

        <a href="{{ route('admin.reported.blogs') }}" class="menu-item {{ request()->routeIs('admin.reported.blogs') ? 'active' : '' }}">
            <img src="{{ asset('images/icons/blog.svg') }}" class="menu-icon">
            <span>Monitor Reported Blog</span>
        </a>

        <a href="{{ route('admin.announcements') }}" class="menu-item {{ request()->routeIs('admin.announcements') ? 'active' : '' }}">
            <img src="{{ asset('images/icons/message.svg') }}" class="menu-icon">
            <span>Publish Announcements</span>
        </a>

        <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #eee;"></div>

        <a href="{{ route('admin.account.settings') }}" class="menu-item {{ request()->routeIs('admin.account.settings') ? 'active' : '' }}">
            <img src="{{ asset('images/icons/settings.svg') }}" class="menu-icon">
            <span>Account Settings</span>
        </a>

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
    <div class="content-area">
        @yield('content')
    </div>
</main>

</body>
</html>
