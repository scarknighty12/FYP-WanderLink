@extends('layouts.admin-sidebar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        body { display: block; height: auto; }
        .admin-dashboard { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .dashboard-header { margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid #C4932F; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 32px; }
        .stat-card { background: #fffdf5; border: 2px solid #C4932F; border-radius: 12px; padding: 20px; text-align: center; }
        .stat-card h3 { font-size: 2.5rem; margin: 0; color: #C4932F; }
        .stat-card p { margin: 8px 0 0 0; color: #666; font-weight: 500; }
        .stat-card.alert { background: #fff4f4; border-color: #e03e31; }
        .stat-card.alert h3 { color: #e03e31; }
        .section-card { background: #fffdf5; border: 2px solid #C4932F; border-radius: 12px; padding: 20px; margin-bottom: 24px; }
        .section-card h3 { margin: 0 0 16px 0; color: #333; }
        .section-card a { color: #C4932F; text-decoration: none; font-weight: 500; }
        .section-card a:hover { text-decoration: underline; }
        .list-item { display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #eee; }
        .list-item:last-child { border-bottom: none; }
        .list-item-info { display: flex; align-items: center; gap: 12px; }
        .list-item-avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid #C4932F; }
        .list-item-avatar-placeholder { width: 40px; height: 40px; border-radius: 50%; background: #C4932F; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }
        .list-item-details { flex: 1; }
        .list-item-title { font-weight: 600; margin: 0; }
        .list-item-meta { font-size: 0.85rem; color: #666; margin: 4px 0 0 0; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .badge-pending { background: #fff4e5; color: #ff6b00; }
        .badge-resolved { background: #e7f6e7; color: #1a7f37; }
        .nav-links { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 16px; }
        .nav-links a { padding: 10px 20px; background: #C4932F; color: white; border-radius: 8px; text-decoration: none; font-weight: 500; }
        .nav-links a:hover { background: #a37829; }
        .empty-state { text-align: center; padding: 32px; color: #999; }
    </style>
@endpush

@section('content')
<div class="admin-dashboard">
    <div class="dashboard-header">
        <h1>Admin Dashboard</h1>
        <p style="margin: 8px 0 0 0; color: #666;">Welcome back, {{ Auth::user()->userName }}!</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>{{ $stats['total_users'] }}</h3>
            <p>Total Users</p>
        </div>
        <div class="stat-card">
            <h3>{{ $stats['total_itineraries'] }}</h3>
            <p>Total Trips</p>
        </div>
        <div class="stat-card">
            <h3>{{ $stats['total_blog_posts'] }}</h3>
            <p>Blog Posts</p>
        </div>
        <div class="stat-card {{ $stats['pending_user_reports'] > 0 ? 'alert' : '' }}">
            <h3>{{ $stats['pending_user_reports'] }}</h3>
            <p>Pending User Reports</p>
        </div>
        <div class="stat-card {{ $stats['pending_blog_reports'] > 0 ? 'alert' : '' }}">
            <h3>{{ $stats['pending_blog_reports'] }}</h3>
            <p>Pending Blog Reports</p>
        </div>
        <div class="stat-card">
            <h3>{{ $stats['active_announcements'] }}</h3>
            <p>Active Announcements</p>
        </div>
    </div>

    <div class="section-card">
        <h3>Quick Navigation</h3>
        <div class="nav-links">
            <a href="{{ route('admin.reported.users') }}">Reported Users</a>
            <a href="{{ route('admin.reported.blogs') }}">Reported Blogs</a>
            <a href="{{ route('admin.announcements') }}">Manage Announcements</a>
        </div>
    </div>

    <div class="section-card">
        <h3>Recent Users <a href="#" style="float: right; font-size: 0.9rem;">View All</a></h3>
        @if($recentUsers->count() > 0)
            @foreach($recentUsers as $user)
                <div class="list-item">
                    <div class="list-item-info">
                        @if($user->profileImg)
                            <img src="{{ asset('storage/' . $user->profileImg) }}" alt="{{ $user->userName }}" class="list-item-avatar">
                        @else
                            <div class="list-item-avatar-placeholder">{{ strtoupper(substr($user->userName, 0, 1)) }}</div>
                        @endif
                        <div class="list-item-details">
                            <p class="list-item-title">{{ $user->userName }}</p>
                            <p class="list-item-meta">{{ $user->userEmail }} · Joined {{ $user->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <span class="badge" style="background: #f5f5f5; color: #666;">{{ $user->userRole }}</span>
                </div>
            @endforeach
        @else
            <div class="empty-state">No users registered yet.</div>
        @endif
    </div>

    <div class="section-card">
        <h3>Recent User Reports <a href="{{ route('admin.reported.users') }}" style="float: right; font-size: 0.9rem;">View All</a></h3>
        @if($recentReports->count() > 0)
            @foreach($recentReports as $report)
                <div class="list-item">
                    <div class="list-item-info">
                        <div class="list-item-details">
                            <p class="list-item-title">{{ $report->reportedUser->userName }} reported by {{ $report->reporter->userName }}</p>
                            <p class="list-item-meta">{{ str_replace('_', ' ', ucfirst($report->reason)) }} · {{ $report->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <span class="badge badge-{{ $report->status }}">{{ str_replace('_', ' ', ucfirst($report->status)) }}</span>
                </div>
            @endforeach
        @else
            <div class="empty-state">No user reports yet.</div>
        @endif
    </div>

    <div class="section-card">
        <h3>Recent Blog Reports <a href="{{ route('admin.reported.blogs') }}" style="float: right; font-size: 0.9rem;">View All</a></h3>
        @if($recentBlogReports->count() > 0)
            @foreach($recentBlogReports as $report)
                <div class="list-item">
                    <div class="list-item-info">
                        <div class="list-item-details">
                            <p class="list-item-title">{{ $report->blogPost->title }}</p>
                            <p class="list-item-meta">Reported by {{ $report->reporter->userName }} · {{ $report->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <span class="badge badge-{{ $report->status }}">{{ str_replace('_', ' ', ucfirst($report->status)) }}</span>
                </div>
            @endforeach
        @else
            <div class="empty-state">No blog reports yet.</div>
        @endif
    </div>
</div>
@endsection
