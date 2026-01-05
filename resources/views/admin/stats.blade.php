@extends('layouts.admin-sidebar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        body { display: block; height: auto; }
        .stats-page { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .page-header { margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid #C4932F; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; margin-bottom: 32px; }
        .stat-card { background: #fffdf5; border: 2px solid #C4932F; border-radius: 12px; padding: 24px; }
        .stat-card .label { color: #666; font-size: 0.9rem; margin-bottom: 8px; }
        .stat-card .value { font-size: 2.5rem; color: #C4932F; font-weight: 700; }
        .stat-card .sub-value { font-size: 0.85rem; color: #999; margin-top: 8px; }
        .section-card { background: #fffdf5; border: 2px solid #C4932F; border-radius: 12px; padding: 24px; margin-bottom: 24px; }
        .section-card h3 { margin: 0 0 20px 0; color: #333; font-size: 1.25rem; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        .table th { background: #f5f5f5; font-weight: 600; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .badge-pending { background: #fff4e5; color: #ff6b00; }
        .badge-under_review { background: #e3f2fd; color: #1976d2; }
        .badge-resolved { background: #e7f6e7; color: #1a7f37; }
        .badge-dismissed { background: #f5f5f5; color: #666; }
    </style>
@endpush

@section('content')
<div class="stats-page">
    <div class="page-header">
        <h1>View Statistics</h1>
        <p style="margin: 8px 0 0 0; color: #666;">Comprehensive platform metrics and analytics</p>
    </div>

    <!-- This Month's Activity -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="label">New Users This Month</div>
            <div class="value">{{ $usersThisMonth }}</div>
            <div class="sub-value">{{ now()->format('F Y') }}</div>
        </div>
        <div class="stat-card">
            <div class="label">New Trips This Month</div>
            <div class="value">{{ $tripsThisMonth }}</div>
            <div class="sub-value">{{ now()->format('F Y') }}</div>
        </div>
        <div class="stat-card">
            <div class="label">New Blogs This Month</div>
            <div class="value">{{ $blogsThisMonth }}</div>
            <div class="sub-value">{{ now()->format('F Y') }}</div>
        </div>
    </div>

    <!-- Report Status Breakdown -->
    <div class="stats-grid">
        <div class="section-card">
            <h3>User Reports by Status</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(['pending', 'under_review', 'resolved', 'dismissed'] as $status)
                    <tr>
                        <td><span class="badge badge-{{ $status }}">{{ str_replace('_', ' ', ucfirst($status)) }}</span></td>
                        <td>{{ $userReportsByStatus[$status] ?? 0 }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="section-card">
            <h3>Blog Reports by Status</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(['pending', 'under_review', 'resolved', 'dismissed'] as $status)
                    <tr>
                        <td><span class="badge badge-{{ $status }}">{{ str_replace('_', ' ', ucfirst($status)) }}</span></td>
                        <td>{{ $blogReportsByStatus[$status] ?? 0 }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top Users by Reviews -->
    @if($topUsers->count() > 0)
    <div class="section-card">
        <h3>Top Users by Reviews</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>User</th>
                    <th>Reviews Received</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topUsers as $index => $user)
                <tr>
                    <td>#{{ $index + 1 }}</td>
                    <td>{{ $user->userName }}</td>
                    <td>{{ $user->reviews_received_count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
