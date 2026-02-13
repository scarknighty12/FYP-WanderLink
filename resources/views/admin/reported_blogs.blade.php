@extends('layouts.admin-sidebar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        body { display: block; height: auto; }
        .reports-container { max-width: 1000px; margin: 0 auto; padding: 20px; }
        .reports-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid #C4932F; }
        .report-card { background: #fffdf5; border: 2px solid #C4932F; border-radius: 12px; padding: 24px; margin-bottom: 16px; }
        .report-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 16px; }
        .report-info { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 2px solid #C4932F; }
        .user-avatar-placeholder { width: 48px; height: 48px; border-radius: 50%; background: #C4932F; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; font-weight: bold; }
        .report-meta { font-size: 0.85rem; color: #666; margin-top: 4px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-weight: bold; font-size: 0.85rem; margin-right: 8px; }
        .badge:last-child { margin-right: 0; }
        .badge-inappropriate_content { background: #f0b3ae; color: #b42318; }
        .badge-spam { background: #fff4e5; color: #ff6b00; }
        .badge-misinformation { background: #fff4e5; color: #ff6b00; }
        .badge-harassment { background: #f0b3ae; color: #b42318; }
        .badge-copyright_violation { background: #e7f6ff; color: #0066cc; }
        .badge-other { background: #f5f5f5; color: #666; }
        .badge-pending { background: #fff4e5; color: #ff6b00; }
        .badge-under_review { background: #e7f6ff; color: #0066cc; }
        .badge-resolved { background: #e7f6e7; color: #1a7f37; }
        .badge-dismissed { background: #f5f5f5; color: #666; }
        .blog-preview { background: white; border: 1px solid #e8e8e8; border-radius: 8px; padding: 16px; margin: 12px 0; }
        .blog-preview h4 { margin: 0 0 8px 0; color: #333; font-size: 1.1rem; }
        .blog-preview p { font-size: 0.9rem; color: #666; margin: 0 0 4px 0; }
        .blog-preview a { color: #C4932F; text-decoration: none; font-weight: 500; display: inline-flex; align-items: center; }
        .blog-preview a:hover { text-decoration: underline; }
        .report-description { background: #f5f5f5; border-radius: 8px; padding: 12px; margin: 12px 0; color: #333; line-height: 1.6; }
        .status-form { background: #f5f5f5; padding: 16px; border-radius: 8px; margin-top: 16px; }
        .status-form label { display: block; font-size: 0.9rem; font-weight: 600; margin-bottom: 6px; color: #333; }
        .status-form select, .status-form textarea { width: 100%; padding: 10px 12px; border-radius: 8px; border: 2px solid #C4932F; margin-bottom: 12px; font-size: 0.9rem; font-family: inherit; background: white; }
        .status-form textarea { resize: vertical; min-height: 60px; }
        .status-form .form-row { display: grid; grid-template-columns: 1fr 2fr; gap: 16px; margin-bottom: 12px; }
        .no-reports { text-align: center; padding: 60px 20px; color: #999; }
        .no-reports svg { width: 64px; height: 64px; margin-bottom: 16px; opacity: 0.3; }
        .filter-bar { display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap; }
        .filter-bar a { padding: 8px 16px; border: 2px solid #C4932F; border-radius: 8px; text-decoration: none; color: #333; font-weight: 500; transition: all 0.2s; }
        .filter-bar a:hover { background: #fffdf5; }
        .filter-bar .active { background: #C4932F; color: white; border-color: #C4932F; }
        .pending-badge { background: #fff4e5; color: #ff6b00; padding: 6px 14px; border-radius: 20px; font-weight: 600; font-size: 0.9rem; }
        .blog-image { width: 100%; max-width: 400px; height: auto; border-radius: 8px; margin-top: 12px; border: 1px solid #e8e8e8; }
        .admin-notes { background: #e7f6ff; border: 1px solid #b3d9ff; padding: 12px; border-radius: 8px; margin: 12px 0; }
        .admin-notes strong { color: #0066cc; }
        .user-info-row { display: flex; gap: 24px; margin-bottom: 12px; }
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
        .user-info-item { flex: 1; }
        .user-info-label { font-size: 0.8rem; color: #888; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }
        .user-info-content { display: flex; align-items: center; gap: 8px; }
        .user-info-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 2px solid #C4932F; }
        .user-info-avatar-placeholder { width: 32px; height: 32px; border-radius: 50%; background: #C4932F; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem; font-weight: bold; }
        .alert-banner { padding: 12px 16px; border-radius: 8px; border-left: 4px solid; margin-bottom: 16px; }
    </style>
@endpush

@section('content')
<div class="reports-container">
    <div class="reports-header">
        <div>
            <h1>Reported Blog Posts Management</h1>
            <p style="margin: 8px 0 0 0; color: #666; font-size: 0.9rem;">Review and manage reported blog content</p>
        </div>
        @if($pendingCount > 0)
            <span class="pending-badge">{{ $pendingCount }} Pending</span>
        @endif
    </div>

    <div class="filter-bar">
        <a href="{{ route('admin.reported.blogs', ['status' => 'all']) }}" class="{{ $status === 'all' ? 'active' : '' }}">All</a>
        <a href="{{ route('admin.reported.blogs', ['status' => 'pending']) }}" class="{{ $status === 'pending' ? 'active' : '' }}">Pending</a>
        <a href="{{ route('admin.reported.blogs', ['status' => 'under_review']) }}" class="{{ $status === 'under_review' ? 'active' : '' }}">Under Review</a>
        <a href="{{ route('admin.reported.blogs', ['status' => 'resolved']) }}" class="{{ $status === 'resolved' ? 'active' : '' }}">Resolved</a>
        <a href="{{ route('admin.reported.blogs', ['status' => 'dismissed']) }}" class="{{ $status === 'dismissed' ? 'active' : '' }}">Dismissed</a>
    </div>

    @if(session('success'))
        <div class="alert-banner" style="background: #e7f6e7; color: #1a7f37; border-color: #6ac085;">
            {{ session('success') }}
        </div>
    @endif

    @forelse($reports as $report)
        <div class="report-card">
            <div class="report-header">
                <div>
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <span class="badge badge-{{ $report->reason }}">
                            {{ str_replace('_', ' ', ucfirst($report->reason)) }}
                        </span>
                        <span class="badge badge-{{ $report->status }}">
                            {{ str_replace('_', ' ', ucfirst($report->status)) }}
                        </span>
                    </div>
                    <div class="report-meta">
                        Reported on {{ $report->created_at->format('d M Y, g:i A') }}
                    </div>
                </div>
            </div>

            <div class="user-info-row">
                <div class="user-info-item">
                    <div class="user-info-label">Reporter</div>
                    <div class="user-info-content">
                        @if($report->reporter->profileImg)
                            <img src="{{ asset('storage/' . $report->reporter->profileImg) }}" alt="{{ $report->reporter->userName }}" class="user-info-avatar">
                        @else
                            <div class="user-info-avatar-placeholder">
                                {{ strtoupper(substr($report->reporter->userName, 0, 1)) }}
                            </div>
                        @endif
                        <span>{{ $report->reporter->userName }}</span>
                    </div>
                </div>
            </div>

            <div class="blog-preview">
                <h4>{{ $report->blogPost->title }}</h4>
                <p style="display: flex; align-items: center; gap: 8px;">
                    <span>By {{ $report->blogPost->author->userName }}</span>
                    <span style="color: #ccc;">·</span>
                    <span>Posted {{ $report->blogPost->created_at->diffForHumans() }}</span>
                </p>
                <p style="margin-top: 8px; line-height: 1.5;">{{ Str::limit(strip_tags($report->blogPost->content), 200) }}</p>
                <div style="margin-top: 12px;">
                    <a href="{{ route('community.blog') }}" target="_blank">View Blog Post →</a>
                </div>
                @if($report->blogPost->image)
                    <img src="{{ asset('images/blog/' . $report->blogPost->image) }}" alt="Blog image" class="blog-image">
                @endif
            </div>

            @if($report->description)
                <div class="report-description">
                    <strong style="display: block; margin-bottom: 4px; color: #333;">Report Description:</strong>
                    {{ nl2br(e($report->description)) }}
                </div>
            @endif

            @if($report->admin_notes)
                <div class="admin-notes">
                    <strong>Admin Notes:</strong>
                    <div style="margin-top: 4px; line-height: 1.6;">{{ nl2br(e($report->admin_notes)) }}</div>
                </div>
            @endif

            <div class="action-buttons">
                <button type="button" class="btn-warning" onclick="openWarnModal({{ $report->blogPost->id }}, {{ $report->blogPost->author->id }}, {{ $report->id }})">
                    Give Warning
                </button>
                <button type="button" class="btn-danger" onclick="openDeleteModal({{ $report->blogPost->id }}, '{{ str_replace("'", "\'", $report->blogPost->title) }}', {{ $report->id }})">
                    Delete Post
                </button>
            </div>

            <form method="POST" action="{{ route('admin.blog.report.update', $report) }}" class="status-form">
                @csrf
                @method('PATCH')
                <div class="form-row">
                    <div>
                        <label for="status-{{ $report->id }}">Update Status</label>
                        <select name="status" id="status-{{ $report->id }}" required>
                            <option value="pending" {{ $report->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="under_review" {{ $report->status === 'under_review' ? 'selected' : '' }}>Under Review</option>
                            <option value="resolved" {{ $report->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="dismissed" {{ $report->status === 'dismissed' ? 'selected' : '' }}>Dismissed</option>
                        </select>
                    </div>
                    <div>
                        <label for="notes-{{ $report->id }}">Admin Notes</label>
                        <textarea name="admin_notes" id="notes-{{ $report->id }}" rows="2" placeholder="Add notes about this report...">{{ $report->admin_notes }}</textarea>
                    </div>
                </div>
                <button type="submit" class="auth-btn">Update Report</button>
            </form>
        </div>
    @empty
        <div class="no-reports">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <p>No blog reports found.</p>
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
        <div class="modal-title">Issue Warning to Blog Author</div>
        <div style="background: #fffdf5; border-left: 4px solid #ff6b00; padding: 12px 16px; margin-bottom: 20px; border-radius: 4px;">
            <p style="margin: 0; font-size: 0.9rem; color: #666;">This will send a notification to the blog author explaining why their post was removed.</p>
        </div>
        <form method="POST" action="{{ route('admin.blog.post.warn', ['blogPost' => '__BLOGPOST__']) }}" id="warnForm">
            @csrf
            <input type="hidden" name="report_id" id="warnReportId" value="">
            <div style="padding: 10px">
                <label for="warnReason" style="display: block; font-size: 0.9rem; font-weight: 600; margin-bottom: 8px; color: #333;">Reason for Removal</label>
                <textarea name="reason" id="warnReason" class="modal-textarea" placeholder="e.g., Inappropriate content, violates community guidelines, spam, etc." required rows="4" ></textarea>
            </div>
            <div class="modal-buttons">
                <button type="button" class="auth-btn" style="background: #f5f5f5; color: #666; border: 2px solid #ddd;" onclick="closeWarnModal()">Cancel</button>
                <button type="submit" class="auth-btn" style="background: #ff6b00; color: white; border: 2px solid #ff6b00;">Issue Warning</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-title">Delete Blog Post</div>
        <p style="margin-bottom: 16px;">Are you sure you want to delete <strong id="deleteBlogTitle"></strong>?</p>
        <p style="color: #b42318; margin-bottom: 16px;">This will permanently delete the blog post and all associated comments and likes. This action cannot be undone.</p>
        <div class="modal-buttons">
            <button type="button" class="auth-btn" style="background: #f5f5f5; color: #666;" onclick="closeDeleteModal()">Cancel</button>
            <form method="POST" action="{{ route('admin.blog.post.delete', ['blogPost' => '__BLOGPOST__']) }}" id="deleteForm" style="display: inline;">
                @csrf
                @method('DELETE')
                <input type="hidden" name="report_id" id="deleteReportId" value="">
                <button type="submit" class="auth-btn" style="background: #b42318; color: white;">Delete Post</button>
            </form>
        </div>
    </div>
</div>

<script>
function openWarnModal(blogPostId, authorId, reportId) {
    const form = document.getElementById('warnForm');
    const reportInput = document.getElementById('warnReportId');
    form.action = form.action.replace('__BLOGPOST__', blogPostId);
    reportInput.value = reportId;
    document.getElementById('warnModal').classList.add('active');
}

function closeWarnModal() {
    document.getElementById('warnModal').classList.remove('active');
}

function openDeleteModal(blogPostId, blogTitle, reportId) {
    const form = document.getElementById('deleteForm');
    const reportInput = document.getElementById('deleteReportId');
    form.action = form.action.replace('__BLOGPOST__', blogPostId);
    document.getElementById('deleteBlogTitle').textContent = blogTitle;
    reportInput.value = reportId;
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
