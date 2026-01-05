@extends('layouts.admin-sidebar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        body { display: block; height: auto; }
        .reports-container { max-width: 1000px; margin: 0 auto; padding: 20px; }
        .reports-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid #C4932F; }
        .report-card { background: #fffdf5; border: 2px solid #C4932F; border-radius: 12px; padding: 20px; margin-bottom: 16px; }
        .report-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 12px; }
        .report-info { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 2px solid #C4932F; }
        .user-avatar-placeholder { width: 48px; height: 48px; border-radius: 50%; background: #C4932F; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; font-weight: bold; }
        .report-meta { font-size: 0.85rem; color: #666; }
        .report-reason { display: inline-block; padding: 4px 12px; border-radius: 20px; font-weight: bold; font-size: 0.85rem; margin-bottom: 8px; }
        .reason-inappropriate_behavior { background: #f0b3ae; color: #b42318; }
        .reason-fraud_scam { background: #f0b3ae; color: #b42318; }
        .reason-no_show { background: #fff4e5; color: #ff6b00; }
        .reason-cancellation_without_notice { background: #fff4e5; color: #ff6b00; }
        .reason-rude_disrespectful { background: #fff4e5; color: #ff6b00; }
        .reason-safety_concern { background: #fde8e8; color: #b42318; }
        .reason-other { background: #f5f5f5; color: #666; }
        .report-status { display: inline-block; padding: 4px 12px; border-radius: 20px; font-weight: bold; font-size: 0.85rem; }
        .status-pending { background: #fff4e5; color: #ff6b00; }
        .status-under_review { background: #e7f6ff; color: #0066cc; }
        .status-resolved { background: #e7f6e7; color: #1a7f37; }
        .status-dismissed { background: #f5f5f5; color: #666; }
        .report-description { background: #f5f5f5; border-radius: 8px; padding: 12px; margin: 12px 0; color: #333; line-height: 1.6; }
        .report-trip { font-size: 0.85rem; color: #888; margin-bottom: 8px; }
        .admin-actions { display: flex; gap: 8px; margin-top: 12px; padding-top: 12px; border-top: 1px solid #ddd; }
        .admin-actions form { display: inline; }
        .status-form { background: #f5f5f5; padding: 12px; border-radius: 8px; margin-top: 12px; }
        .status-form select, .status-form textarea { width: 100%; padding: 8px; border-radius: 8px; border: 2px solid #C4932F; margin-bottom: 8px; }
        .no-reports { text-align: center; padding: 40px; color: #666; }
        .filter-bar { display: flex; gap: 12px; margin-bottom: 16px; }
        .filter-bar a { padding: 8px 16px; border: 2px solid #C4932F; border-radius: 8px; text-decoration: none; color: #333; }
        .filter-bar .active { background: #C4932F; color: white; }
        .pending-badge { background: #fff4e5; color: #ff6b00; padding: 4px 12px; border-radius: 20px; font-weight: bold; }
    </style>
@endpush

@section('content')
<div class="reports-container">
    <div class="reports-header">
        <h1>Reported Users Management</h1>
        @if($pendingCount > 0)
            <span class="pending-badge">{{ $pendingCount }} Pending</span>
        @endif
    </div>

    <div class="filter-bar">
        <a href="{{ route('admin.reported.users', ['status' => 'all']) }}" class="{{ $status === 'all' ? 'active' : '' }}">All</a>
        <a href="{{ route('admin.reported.users', ['status' => 'pending']) }}" class="{{ $status === 'pending' ? 'active' : '' }}">Pending</a>
        <a href="{{ route('admin.reported.users', ['status' => 'under_review']) }}" class="{{ $status === 'under_review' ? 'active' : '' }}">Under Review</a>
        <a href="{{ route('admin.reported.users', ['status' => 'resolved']) }}" class="{{ $status === 'resolved' ? 'active' : '' }}">Resolved</a>
        <a href="{{ route('admin.reported.users', ['status' => 'dismissed']) }}" class="{{ $status === 'dismissed' ? 'active' : '' }}">Dismissed</a>
    </div>

    @if(session('success'))
        <div class="alert-banner" style="background: #e7f6e7; color: #1a7f37; border-color: #6ac085; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    @forelse($reports as $report)
        <div class="report-card">
            <div class="report-header">
                <div>
                    <span class="report-reason reason-{{ $report->reason }}">
                        {{ str_replace('_', ' ', ucfirst($report->reason)) }}
                    </span>
                    <span class="report-status status-{{ $report->status }}">
                        {{ str_replace('_', ' ', ucfirst($report->status)) }}
                    </span>
                    <div class="report-meta">
                        Reported on {{ $report->created_at->format('d M Y, g:i A') }}
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 24px; margin-bottom: 12px;">
                <div>
                    <p style="margin: 0; font-size: 0.85rem; color: #666;">Reporter:</p>
                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px;">
                        @if($report->reporter->profileImg)
                            <img src="{{ asset('storage/' . $report->reporter->profileImg) }}" alt="{{ $report->reporter->userName }}" class="user-avatar" style="width: 32px; height: 32px;">
                        @else
                            <div class="user-avatar-placeholder" style="width: 32px; height: 32px; font-size: 0.9rem;">
                                {{ strtoupper(substr($report->reporter->userName, 0, 1)) }}
                            </div>
                        @endif
                        <span>{{ $report->reporter->userName }}</span>
                    </div>
                </div>
                <div>
                    <p style="margin: 0; font-size: 0.85rem; color: #666;">Reported User:</p>
                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px;">
                        @if($report->reportedUser->profileImg)
                            <img src="{{ asset('storage/' . $report->reportedUser->profileImg) }}" alt="{{ $report->reportedUser->userName }}" class="user-avatar" style="width: 32px; height: 32px;">
                        @else
                            <div class="user-avatar-placeholder" style="width: 32px; height: 32px; font-size: 0.9rem; background: #b42318;">
                                {{ strtoupper(substr($report->reportedUser->userName, 0, 1)) }}
                            </div>
                        @endif
                        <span><strong>{{ $report->reportedUser->userName }}</strong></span>
                    </div>
                </div>
            </div>

            @if($report->itinerary)
                <div class="report-trip">
                    Related Trip: {{ $report->itinerary->trip_name }} ({{ $report->itinerary->departure_date->format('M Y') }})
                </div>
            @endif

            @if($report->description)
                <div class="report-description">
                    <strong>Description:</strong><br>
                    {{ nl2br(e($report->description)) }}
                </div>
            @endif

            @if($report->admin_notes)
                <div style="background: #e7f6ff; padding: 12px; border-radius: 8px; margin: 12px 0;">
                    <strong>Admin Notes:</strong>
                    {{ nl2br(e($report->admin_notes)) }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.user.report.update', $report) }}" class="status-form">
                @csrf
                @method('PATCH')
                <div style="display: flex; gap: 16px;">
                    <div style="flex: 1;">
                        <label style="font-size: 0.9rem; font-weight: bold;">Update Status:</label>
                        <select name="status" required>
                            <option value="pending" {{ $report->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="under_review" {{ $report->status === 'under_review' ? 'selected' : '' }}>Under Review</option>
                            <option value="resolved" {{ $report->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="dismissed" {{ $report->status === 'dismissed' ? 'selected' : '' }}>Dismissed</option>
                        </select>
                    </div>
                    <div style="flex: 2;">
                        <label style="font-size: 0.9rem; font-weight: bold;">Admin Notes:</label>
                        <textarea name="admin_notes" rows="2" placeholder="Add notes about this report...">{{ $report->admin_notes }}</textarea>
                    </div>
                </div>
                <button type="submit" class="auth-btn" style="padding: 8px 16px;">Update Report</button>
            </form>
        </div>
    @empty
        <div class="no-reports">
            <p>No reports found.</p>
        </div>
    @endforelse

    @if($reports->hasPages())
        <div style="display: flex; justify-content: center; margin-top: 24px;">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection
