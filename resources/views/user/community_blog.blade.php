@extends('layouts.sidebar')

@section('content')

<div class="community-blog-container">
    <!-- Header -->
    <div class="blog-header-section">
        <h1>Community Blog</h1>
        <p>Discover travel stories and experiences from fellow adventurers</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <div class="alert-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
            </div>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @forelse($posts as $post)
        <article class="blog-post-card">

            <!-- Post Header -->
            <div class="post-header">
                <div class="author-info">
                    <div class="author-avatar">
                         <div class="avatar-placeholder">
                                <span class="avatar-shortname">{{ strtoupper(substr($post->author->userName ?? 'U', 0, 1)) }}</span>
                            </div>
                    </div>
                    <div class="author-details">
                        <span class="author-name">{{ $post->author ? $post->author->userName : 'Unknown User' }}</span>
                        <span class="post-date">{{ $post->created_at->diffForHumans() }}</span>
                    </div>
                </div>

                @if(auth()->id() === $post->author_id)
                    <form action="{{ route('blog.destroy', $post->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this post?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn" title="Delete post">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/>
                            </svg>
                        </button>
                    </form>
                @endif
            </div>

            <!-- Post Image -->
            @if($post->image)
                <div class="post-image">
                    <img src="{{ asset('images/blog/' . $post->image) }}" alt="{{ $post->title }}">
                </div>
            @endif

            <!-- Post Content -->
            <div class="post-content">
                <h2 class="post-title">{{ $post->title }}</h2>
                <p class="post-text">{{ $post->content }}</p>
            </div>

            <!-- Post Actions -->
            <div class="post-actions">
                <div class="action-buttons">
                    <button class="action-btn like-btn {{ $post->isLikedBy(auth()->id()) ? 'liked' : '' }}"
                            data-post-id="{{ $post->id }}"
                            data-liked="{{ $post->isLikedBy(auth()->id()) ? 'true' : 'false' }}"
                            onclick="toggleLike({{ $post->id }})">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="{{ $post->isLikedBy(auth()->id()) ? '#ef4444' : 'none' }}" stroke="{{ $post->isLikedBy(auth()->id()) ? '#ef4444' : 'currentColor' }}" stroke-width="2">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                        </svg>
                        <span class="like-text">{{ $post->isLikedBy(auth()->id()) ? 'Liked' : 'Like' }}</span>
                        <span class="like-count">({{ $post->likes->count() }})</span>
                    </button>
                    <button class="action-btn comment-btn">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
                        </svg>
                        <span>Comment</span>
                    </button>
                    @if(auth()->id() !== $post->author_id)
                        <button class="action-btn report-btn" onclick="openReportModal({{ $post->id }})" style="margin-bottom : 20px">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 21v-8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v8"/>
                                <path d="M5 11l7-7 7 7"/>
                                <path d="M12 4v12"/>
                            </svg>
                            <span>Report</span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- Comment Form -->
            <form action="{{ route('blog.comment', $post->id) }}" method="POST" class="comment-input-form">
                @csrf
                <div class="comment-input-wrapper">
                    <div class="commenter-avatar">
                           <div class="avatar-placeholder avatar-small">
                                <span class="avatar-shortname">{{ strtoupper(substr(auth()->user()->userName ?? 'U', 0, 1)) }}</span>
                            </div>
                    </div>
                    <input type="text"
                           name="content"
                           class="comment-input"
                           placeholder="Write a comment..."
                           required>
                </div>
            </form>

            <!-- Comments Section -->
            @if($post->comments && $post->comments->count() > 0)
                <div class="comments-section">
                    <div class="comments-header">
                        <span>Comments ({{ $post->comments->count() }})</span>
                    </div>

                    @foreach($post->comments as $comment)
                        <div class="comment-item">
                            <div class="comment-avatar">
                               <div class="avatar-placeholder avatar-small">
                                        <span class="avatar-shortname">{{ strtoupper(substr($comment->user->userName ?? 'U', 0, 1)) }}</span>
                                    </div>
                            </div>
                            <div class="comment-body">
                                <div class="comment-meta">
                                    <span class="comment-author">{{ $comment->user ? $comment->user->userName : 'Unknown User' }}</span>
                                    <button class="reply-toggle" onclick="toggleReplyForm({{ $comment->id }})">Reply</button>
                                </div>
                                <p class="comment-text">{{ $comment->content }}</p>

                                <!-- Reply Form -->
                                <div id="reply-form-{{ $comment->id }}" class="reply-form" style="display: none;">
                                    <form action="{{ route('blog.reply', [$post->id, $comment->id]) }}" method="POST">
                                        @csrf
                                        <div class="reply-input-wrapper">
                                            <input type="text"
                                                   name="content"
                                                   class="reply-input"
                                                   placeholder="Write a reply..."
                                                   required>
                                            <button type="submit" class="reply-submit-btn">
                                                <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                                    <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576 6.636 10.07Zm6.787-8.201L1.591 6.602l4.339 2.76 7.494-7.493Z"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Replies -->
                                @if($comment->replies && $comment->replies->count() > 0)
                                    <div class="replies-list">
                                        @foreach($comment->replies as $reply)
                                            <div class="reply-item">
                                                <div class="comment-avatar">
                                                      <div class="avatar-placeholder avatar-small">
                                                            <span class="avatar-shortname">{{ strtoupper(substr($reply->user->userName ?? 'U', 0, 1)) }}</span>
                                                        </div>
                                                </div>
                                                <div class="comment-body">
                                                    <span class="comment-author">{{ $reply->user ? $reply->user->userName : 'Unknown User' }}</span>
                                                    <p class="comment-text">{{ $reply->content }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </article>
    @empty
        <div class="empty-state">
            <div class="empty-state-icon">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1m2 13a2 2 0 0 1-2-2V7m2 13a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
            </div>
            <h3>No posts yet</h3>
            <p>Be the first to share your travel experiences with the community!</p>
            <a href="{{ route('blog.create') }}" class="create-first-post-btn">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Create First Post
            </a>
        </div>
    @endforelse
</div>

<!-- Floating Create Button -->
<a href="{{ route('blog.create') }}" class="floating-create-btn">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="12" y1="5" x2="12" y2="19"/>
        <line x1="5" y1="12" x2="19" y2="12"/>
    </svg>
</a>

<script>
function toggleReplyForm(commentId) {
    const form = document.getElementById('reply-form-' + commentId);
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

async function toggleLike(postId) {
    const btn = document.querySelector(`.like-btn[data-post-id="${postId}"]`);
    const likeText = btn.querySelector('.like-text');
    const likeCount = btn.querySelector('.like-count');
    const svg = btn.querySelector('svg');

    try {
        const response = await fetch(`/community-blog/${postId}/like`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({})
        });

        if (response.ok) {
            const data = await response.json();

            if (data.liked) {
                btn.classList.add('liked');
                likeText.textContent = 'Liked';
                svg.setAttribute('fill', '#ef4444');
                svg.setAttribute('stroke', '#ef4444');
            } else {
                btn.classList.remove('liked');
                likeText.textContent = 'Like';
                svg.setAttribute('fill', 'none');
                svg.setAttribute('stroke', 'currentColor');
            }

            likeCount.textContent = `(${data.like_count})`;
        }
    } catch (error) {
        console.error('Error toggling like:', error);
    }
}

function openReportModal(postId) {
    const modal = document.getElementById('report-modal');
    const postIdInput = document.getElementById('report-post-id');
    postIdInput.value = postId;
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeReportModal() {
    const modal = document.getElementById('report-modal');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
    // Reset form
    const form = document.getElementById('report-form');
    if (form) form.reset();
    const helpText = document.getElementById('reason-help-text');
    if (helpText) helpText.textContent = '';
}

// Initialize event listeners when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Close modal when clicking outside
    const modal = document.getElementById('report-modal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeReportModal();
            }
        });
    }

    // Handle form submission
    const reportForm = document.getElementById('report-form');
    if (reportForm) {
        reportForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const postId = document.getElementById('report-post-id').value;

            try {
                const response = await fetch(`/community-blog/${postId}/report`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                // Get response text first for debugging
                const responseText = await response.text();
                console.log('Response status:', response.status);
                console.log('Response text:', responseText);

                let data;
                try {
                    data = JSON.parse(responseText);
                } catch (parseError) {
                    console.error('Failed to parse JSON:', parseError);
                    throw new Error('Invalid server response');
                }

                if (response.ok) {
                    alert('Report submitted successfully. Thank you for helping keep our community safe.');
                    closeReportModal();
                } else {
                    alert(data.message || 'Failed to submit report. Please try again.');
                }
            } catch (error) {
                console.error('Error submitting report:', error);
                alert('An error occurred. Please try again.');
            }
        });
    }

    // Update help text based on reason selection
    const reportReason = document.getElementById('report-reason');
    if (reportReason) {
        reportReason.addEventListener('change', function() {
            const helpText = document.getElementById('reason-help-text');
            const messages = {
                inappropriate_content: 'Please describe why this content is inappropriate.',
                spam: 'Please explain how this post constitutes spam.',
                misinformation: 'Please provide details about the misinformation.',
                harassment: 'Please describe the harassing behavior.',
                copyright_violation: 'Please provide details about the copyright violation.',
                other: 'Please provide any additional details.'
            };
            helpText.textContent = messages[this.value] || '';
        });
    }
});
</script>

<!-- Report Modal -->
<div id="report-modal" class="report-modal hidden">
    <div class="report-modal-content">
        <div class="report-modal-header">
            <h2>Report Blog Post</h2>
            <button class="report-modal-close" onclick="closeReportModal()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <form id="report-form">
            @csrf
            <input type="hidden" id="report-post-id" name="blog_post_id" value="">

            <div class="report-form-group">
                <label for="report-reason">Reason for Report</label>
                <select id="report-reason" name="reason" required>
                    <option value="">Select a reason</option>
                    <option value="inappropriate_content">Inappropriate Content</option>
                    <option value="spam">Spam</option>
                    <option value="misinformation">Misinformation</option>
                    <option value="harassment">Harassment</option>
                    <option value="copyright_violation">Copyright Violation</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div class="report-form-group">
                <label for="report-description">Description (Optional)</label>
                <textarea id="report-description" name="description" rows="4" placeholder="Please provide additional details..."></textarea>
                <p id="reason-help-text" class="help-text"></p>
            </div>

            <div class="report-modal-actions">
                <button type="button" class="btn-cancel" onclick="closeReportModal()">Cancel</button>
                <button type="submit" class="btn-submit">Submit Report</button>
            </div>
        </form>
    </div>
</div>

<style>
    * {
        box-sizing: border-box;
    }

    .community-blog-container {
        max-width: 680px;
        margin: 0 auto;
        padding: 0 1rem 5rem 1rem;
    }

    .blog-header-section {
        text-align: center;
        padding: 2rem 0;
    }

    .blog-header-section h1 {
        font-size: 2rem;
        font-weight: 700;
        color: #111827;
        margin: 0 0 0.5rem 0;
    }

    .blog-header-section p {
        color: #6b7280;
        font-size: 1rem;
        margin: 0;
    }

    /* Alert */
    .alert {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.25rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        background: #fef3c7;
        border: 1px solid #fcd34d;
        color: #92400e;
    }

    .alert-icon {
        flex-shrink: 0;
    }

    /* Blog Post Card */
    .blog-post-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08), 0 1px 2px rgba(0, 0, 0, 0.06);
        margin-bottom: 1.5rem;
        overflow: hidden;
        border: 1px solid #fef3c7;
    }

    /* Post Header */
    .post-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
    }

    .author-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .author-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        background: #fef3c7;
    }

    .author-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }

    .avatar-shortname {
        font-weight: 700;
        font-size: 18px;
        text-transform: uppercase;
    }

    .avatar-small {
        width: 32px;
        height: 32px;
    }

    .avatar-small .avatar-shortname {
        font-size: 14px;
    }

    .author-details {
        display: flex;
        flex-direction: column;
    }

    .author-name {
        font-weight: 600;
        color: #111827;
        font-size: 0.9375rem;
    }

    .post-date {
        font-size: 0.8125rem;
        color: #9ca3af;
    }

    .delete-form {
        display: inline;
    }

    .delete-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: none;
        background: #fef2f2;
        color: #dc2626;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .delete-btn:hover {
        background: #fee2e2;
    }

    /* Post Image */
    .post-image {
        width: 100%;
        overflow: hidden;
    }

    .post-image img {
        width: 100%;
        height: auto;
        max-height: 500px;
        object-fit: cover;
    }

    /* Post Content */
    .post-content {
        padding: 1.25rem;
    }

    .post-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #111827;
        margin: 0 0 0.75rem 0;
        line-height: 1.4;
    }

    .post-text {
        color: #4b5563;
        line-height: 1.7;
        margin: 0;
        white-space: pre-wrap;
    }

    /* Post Actions */
    .post-actions {
        padding: 0.75rem 1.25rem;
        border-top: 1px solid #fef3c7;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        border: none;
        background: transparent;
        color: #6b7280;
        font-size: 0.9375rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        min-height: 40px;
        flex-shrink: 0;
    }

    .action-btn svg {
        flex-shrink: 0;
    }

    .action-btn:hover {
        background: #fef9c3;
        color: #92400e;
    }

    .action-btn.like-btn.liked {
        color: #ef4444;
    }

    .action-btn.like-btn.liked:hover {
        background: #fef2f2;
        color: #dc2626;
    }

    .like-count {
        font-size: 0.875rem;
        color: #9ca3af;
    }

    /* Comment Form */
    .comment-input-form {
        padding: 0.75rem 1.25rem;
        border-top: 1px solid #fef3c7;
    }

    .comment-input-wrapper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .commenter-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        background: #fef3c7;
    }

    .commenter-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .comment-input {
        flex: 1;
        padding: 0.625rem 1rem;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        font-size: 0.9375rem;
        background: #fffbeb;
        transition: all 0.2s ease;
    }

    .comment-input:focus {
        outline: none;
        border-color: #f59e0b;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }

    /* Comments Section */
    .comments-section {
        padding: 0.75rem 1.25rem 1.25rem;
        border-top: 1px solid #fef3c7;
    }

    .comments-header {
        font-size: 0.875rem;
        font-weight: 600;
        color: #78350f;
        margin-bottom: 1rem;
    }

    .comment-item {
        display: flex;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .comment-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        background: #fef3c7;
    }

    .comment-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .comment-body {
        flex: 1;
        min-width: 0;
    }

    .comment-meta {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.25rem;
    }

    .comment-author {
        font-weight: 600;
        color: #111827;
        font-size: 0.9375rem;
    }

    .reply-toggle {
        padding: 0;
        border: none;
        background: none;
        color: #d97706;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
    }

    .reply-toggle:hover {
        text-decoration: underline;
    }

    .comment-text {
        color: #4b5563;
        font-size: 0.9375rem;
        line-height: 1.6;
        margin: 0;
        word-wrap: break-word;
    }

    /* Reply Form */
    .reply-form {
        margin-top: 0.75rem;
    }

    .reply-input-wrapper {
        display: flex;
        gap: 0.5rem;
    }

    .reply-input {
        flex: 1;
        padding: 0.5rem 0.75rem;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        font-size: 0.875rem;
    }

    .reply-input:focus {
        outline: none;
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }

    .reply-submit-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: none;
        background: #f59e0b;
        color: white;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .reply-submit-btn:hover {
        background: #d97706;
    }

    /* Replies List */
    .replies-list {
        margin-top: 0.75rem;
        padding-left: 0.75rem;
        border-left: 2px solid #fef3c7;
    }

    .reply-item {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
    }

    .reply-item .comment-avatar {
        width: 28px;
        height: 28px;
    }

    .reply-item .comment-author {
        font-size: 0.875rem;
    }

    .reply-item .comment-text {
        font-size: 0.875rem;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-state-icon {
        color: #fcd34d;
        margin-bottom: 1.5rem;
    }

    .empty-state h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #111827;
        margin: 0 0 0.5rem 0;
    }

    .empty-state p {
        color: #6b7280;
        margin: 0 0 1.5rem 0;
    }

    .create-first-post-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        transition: all 0.2s ease;
    }

    .create-first-post-btn:hover {
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
        box-shadow: 0 6px 16px rgba(245, 158, 11, 0.4);
        transform: translateY(-1px);
    }

    /* Floating Create Button */
    .floating-create-btn {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
        transition: all 0.3s ease;
        z-index: 100;
    }

    .floating-create-btn:hover {
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
        box-shadow: 0 8px 25px rgba(245, 158, 11, 0.5);
        transform: scale(1.05);
    }

    @media (max-width: 640px) {
        .blog-header-section h1 {
            font-size: 1.5rem;
        }

        .floating-create-btn {
            bottom: 1.5rem;
            right: 1.5rem;
            width: 52px;
            height: 52px;
        }

        .report-modal-content {
            margin: 1rem;
            max-width: calc(100% - 2rem);
        }
    }

    /* Report Button */
    .report-btn:hover {
        background: #fef2f2;
        color: #dc2626;
    }

    /* Report Modal */
    .report-modal {
        display: flex;
        align-items: center;
        justify-content: center;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        padding: 1rem;
    }

    .report-modal.hidden {
        display: none;
    }

    .report-modal-content {
        background: white;
        border-radius: 16px;
        max-width: 500px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .report-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.5rem;
        border-bottom: 1px solid #fef3c7;
    }

    .report-modal-header h2 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #111827;
        margin: 0;
    }

    .report-modal-close {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: none;
        background: #fef2f2;
        color: #dc2626;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .report-modal-close:hover {
        background: #fee2e2;
    }

    .report-form-group {
        padding: 1.25rem 1.5rem;
    }

    .report-form-group:not(:last-child) {
        border-bottom: 1px solid #fef3c7;
    }

    .report-form-group label {
        display: block;
        font-weight: 600;
        color: #374151;
        font-size: 0.9375rem;
        margin-bottom: 0.5rem;
    }

    .report-form-group select,
    .report-form-group textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.9375rem;
        font-family: inherit;
        background: #fffbeb;
        transition: all 0.2s ease;
    }

    .report-form-group select:focus,
    .report-form-group textarea:focus {
        outline: none;
        border-color: #f59e0b;
        background: white;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }

    .report-form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .help-text {
        margin-top: 0.5rem;
        font-size: 0.875rem;
        color: #6b7280;
    }

    .report-modal-actions {
        display: flex;
        gap: 0.75rem;
        padding: 1.25rem 1.5rem;
        border-top: 1px solid #fef3c7;
        justify-content: flex-end;
    }

    .btn-cancel,
    .btn-submit {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-size: 0.9375rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-cancel {
        background: white;
        border: 1px solid #e5e7eb;
        color: #6b7280;
    }

    .btn-cancel:hover {
        background: #f9fafb;
        border-color: #d1d5db;
    }

    .btn-submit {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border: none;
        color: white;
    }

    .btn-submit:hover {
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
    }
</style>

@endsection
