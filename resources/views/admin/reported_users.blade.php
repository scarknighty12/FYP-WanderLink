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
        .action-buttons { display: flex; gap: 12px; margin-top: 16px; padding-top: 16px; border-top: 2px solid #C4932F; }
        .btn-warning { background: #fff4e5; color: #ff6b00; border: 2px solid #ff6b00; padding: 10px 20px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: all 0.2s; text-decoration: none; display: inline-block; }
        .btn-warning:hover { background: #ff6b00; color: white; }
        .btn-danger { background: #fde8e8; color: #b42318; border: 2px solid #b42318; padding: 10px 20px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: all 0.2s; text-decoration: none; display: inline-block; }
        .btn-danger:hover { background: #b42318; color: white; }
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; }
        .modal-overlay.active { display: flex; }
        .modal-content { background: white; padding: 24px; border-radius: 12px; max-width: 500px; width: 90%; border: 2px solid #C4932F; }
        .modal-title { font-size: 1.2rem; font-weight: bold; margin-bottom: 16px; }
        .modal-textarea { width: 100%; padding: 12px; border: 2px solid #C4932F; border-radius: 8px; margin-bottom: 16px; min-height: 100px; font-family: inherit; }
        .modal-buttons { display: flex; gap: 12px; justify-content: flex-end; }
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

            <div class="action-buttons">
                <button type="button" class="btn-warning" onclick="openWarnModal({{ $report->reportedUser->id }}, {{ $report->id }})">
                    Give Warning
                </button>
                <button type="button" class="btn-danger" onclick="openDeleteModal({{ $report->reportedUser->id }}, '{{ $report->reportedUser->userName }}')">
                    Delete Account
                </button>
            </div>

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

<!-- Warning Modal -->
<div id="warnModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-title">Issue Warning to User</div>
        <form method="POST" action="{{ route('admin.user.warn', ['user' => '__USER__']) }}" id="warnForm">
            @csrf
            <input type="hidden" name="report_id" id="warnReportId" value="">
            <textarea name="reason" class="modal-textarea" placeholder="Enter the warning reason (e.g., violation of community guidelines, inappropriate behavior, etc.)..." required></textarea>
            <div class="modal-buttons">
                <button type="button" class="auth-btn" style="background: #f5f5f5; color: #666;" onclick="closeWarnModal()">Cancel</button>
                <button type="submit" class="auth-btn" style="background: #ff6b00; color: white;">Issue Warning</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-title">Delete User Account</div>
        <p style="margin-bottom: 16px;">Are you sure you want to delete <strong id="deleteUserName"></strong>'s account? This action cannot be undone.</p>
        <p style="color: #b42318; margin-bottom: 16px;">This will permanently delete all of their data including trips, reviews, messages, and profile information.</p>
        <div class="modal-buttons">
            <button type="button" class="auth-btn" style="background: #f5f5f5; color: #666;" onclick="closeDeleteModal()">Cancel</button>
            <form method="POST" action="{{ route('admin.user.delete', ['user' => '__USER__']) }}" id="deleteForm" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="auth-btn" style="background: #b42318; color: white;">Delete Account</button>
            </form>
        </div>
    </div>
</div>

<script>
function openWarnModal(userId, reportId) {
    const form = document.getElementById('warnForm');
    const reportInput = document.getElementById('warnReportId');
    form.action = form.action.replace('__USER__', userId);
    reportInput.value = reportId;
    document.getElementById('warnModal').classList.add('active');
}

function closeWarnModal() {
    document.getElementById('warnModal').classList.remove('active');
}

function openDeleteModal(userId, userName) {
    const form = document.getElementById('deleteForm');
    form.action = form.action.replace('__USER__', userId);
    document.getElementById('deleteUserName').textContent = userName;
    document.getElementById('deleteModal').classList.add('active');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('active');
}

// Close modals when clicking outside
document.getElementById('warnModal').addEventListener('click', function(e) {
    if (e.target === this) closeWarnModal();
});

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});
</script>
@endsection
