@extends('layouts.admin-sidebar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        body { display: block; height: auto; }
        .announcements-container { max-width: 1000px; margin: 0 auto; padding: 20px; }
        .announcements-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid #C4932F; }
        .announcement-card { background: #fffdf5; border: 2px solid #C4932F; border-radius: 12px; padding: 20px; margin-bottom: 16px; }
        .announcement-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 12px; }
        .announcement-type { display: inline-block; padding: 4px 12px; border-radius: 20px; font-weight: bold; font-size: 0.85rem; margin-bottom: 8px; }
        .type-info { background: #e7f6ff; color: #0066cc; }
        .type-warning { background: #fff4e5; color: #ff6b00; }
        .type-success { background: #e7f6e7; color: #1a7f37; }
        .type-update { background: #f3e8ff; color: #7c3aed; }
        .announcement-status { display: inline-block; padding: 4px 12px; border-radius: 20px; font-weight: bold; font-size: 0.85rem; }
        .status-active { background: #e7f6e7; color: #1a7f37; }
        .status-inactive { background: #f5f5f5; color: #666; }
        .announcement-content { color: #333; line-height: 1.6; margin: 12px 0; white-space: pre-wrap; }
        .announcement-meta { font-size: 0.85rem; color: #666; margin-top: 12px; padding-top: 12px; border-top: 1px solid #eee; }
        .announcement-actions { display: flex; gap: 8px; margin-top: 12px; }
        .announcement-actions button { padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-weight: 500; }
        .btn-edit { background: #e7f6ff; color: #0066cc; }
        .btn-delete { background: #fff4f4; color: #b42318; }
        .btn-toggle { background: #f5f5f5; color: #666; }
        .create-form { background: #f5f5f5; border-radius: 12px; padding: 20px; margin-bottom: 24px; }
        .create-form h3 { margin: 0 0 16px 0; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 2px solid #C4932F; border-radius: 8px; box-sizing: border-box; }
        .form-group textarea { min-height: 100px; resize: vertical; }
        .form-actions { display: flex; gap: 12px; }
        .no-announcements { text-align: center; padding: 40px; color: #666; }
        .filter-bar { display: flex; gap: 12px; margin-bottom: 16px; }
        .filter-bar a { padding: 8px 16px; border: 2px solid #C4932F; border-radius: 8px; text-decoration: none; color: #333; }
        .filter-bar .active { background: #C4932F; color: white; }
    </style>
@endpush

@section('content')
<div class="announcements-container">
    <div class="announcements-header">
        <h1>Announcements Management</h1>
    </div>

    <div class="create-form">
        <h3>Create New Announcement</h3>
        <form method="POST" action="{{ route('admin.announcement.store') }}">
            @csrf
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" required placeholder="Enter announcement title">
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="content" required placeholder="Enter announcement content"></textarea>
            </div>
            <div class="form-group">
                <label>Type</label>
                <select name="type" required>
                    <option value="info">Info</option>
                    <option value="warning">Warning</option>
                    <option value="success">Success</option>
                    <option value="update">Update</option>
                </select>
            </div>
            <div class="form-group">
                <label>Expires At (Optional)</label>
                <input type="datetime-local" name="expires_at" placeholder="Leave empty for no expiration">
            </div>
            <button type="submit" class="auth-btn">Publish Announcement</button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert-banner" style="background: #e7f6e7; color: #1a7f37; border-color: #6ac085; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="filter-bar">
        <a href="{{ route('admin.announcements', ['status' => 'all']) }}" class="{{ $status === 'all' ? 'active' : '' }}">All</a>
        <a href="{{ route('admin.announcements', ['status' => 'active']) }}" class="{{ $status === 'active' ? 'active' : '' }}">Active</a>
        <a href="{{ route('admin.announcements', ['status' => 'inactive']) }}" class="{{ $status === 'inactive' ? 'active' : '' }}">Inactive</a>
    </div>

    @forelse($announcements as $announcement)
        <div class="announcement-card">
            <div class="announcement-header">
                <div>
                    <span class="announcement-type type-{{ $announcement->type }}">
                        {{ ucfirst($announcement->type) }}
                    </span>
                    <span class="announcement-status status-{{ $announcement->is_active ? 'active' : 'inactive' }}">
                        {{ $announcement->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>

            <h3 style="margin: 8px 0;">{{ $announcement->title }}</h3>
            <div class="announcement-content">{{ $announcement->content }}</div>

            <div class="announcement-meta">
                Published {{ $announcement->published_at ? $announcement->published_at->format('d M Y, g:i A') : 'N/A' }}
                @if($announcement->author)
                    by {{ $announcement->author->userName }}
                @endif
                @if($announcement->expires_at)
                    · Expires {{ $announcement->expires_at->format('d M Y, g:i A') }}
                @endif
            </div>

            <div class="announcement-actions">
                <form method="POST" action="{{ route('admin.announcement.toggle', $announcement) }}" style="display: inline;">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="is_active" value="{{ $announcement->is_active ? '0' : '1' }}">
                    <button type="submit" class="btn-toggle">
                        {{ $announcement->is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                </form>
                <button type="button" class="btn-edit" onclick="openEditModal({{ $announcement->id }}, '{{ addslashes($announcement->title) }}', '{{ addslashes($announcement->content) }}', '{{ $announcement->type }}')">Edit</button>
                <form method="POST" action="{{ route('admin.announcement.delete', $announcement) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <div class="no-announcements">
            <p>No announcements found.</p>
        </div>
    @endforelse

    @if($announcements->hasPages())
        <div style="display: flex; justify-content: center; margin-top: 24px;">
            {{ $announcements->links() }}
        </div>
    @endif
</div>

<div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 24px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <h3 style="margin: 0 0 16px 0;">Edit Announcement</h3>
        <form method="POST" action="{{ route('admin.announcement.update', ':id:') }}" id="editForm">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" id="editTitle" required>
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="content" id="editContent" required></textarea>
            </div>
            <div class="form-group">
                <label>Type</label>
                <select name="type" id="editType" required>
                    <option value="info">Info</option>
                    <option value="warning">Warning</option>
                    <option value="success">Success</option>
                    <option value="update">Update</option>
                </select>
            </div>
            <div class="form-group">
                <label>Expires At (Optional)</label>
                <input type="datetime-local" name="expires_at" id="editExpiresAt">
            </div>
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" id="editIsActive" style="width: auto; margin-right: 8px;">
                    Active
                </label>
            </div>
            <div class="form-actions">
                <button type="submit" class="auth-btn">Update Announcement</button>
                <button type="button" class="auth-btn" style="background: #f5f5f5; color: #666;" onclick="closeEditModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(id, title, content, type) {
    document.getElementById('editForm').action = '{{ route('admin.announcement.update', ':id:') }}'.replace(':id:', id);
    document.getElementById('editTitle').value = title;
    document.getElementById('editContent').value = content;
    document.getElementById('editType').value = type;
    document.getElementById('editModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

window.onclick = function(event) {
    const modal = document.getElementById('editModal');
    if (event.target === modal) {
        closeEditModal();
    }
}
</script>
@endsection
