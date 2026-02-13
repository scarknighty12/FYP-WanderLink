@extends('layouts.sidebar')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/user/home.css') }}">
@endpush

@section('content')
<div class="announcements-user-container">
    <!-- Header Section -->
    <div class="announcements-header">
        <h1>Announcements</h1>
        <p>Stay updated with the latest news and updates from WanderLink</p>
    </div>

    @forelse($announcements as $announcement)
        <div class="announcement-card">
            <div class="announcement-header">
                <span class="announcement-type type-{{ $announcement->type }}">
                    {{ ucfirst($announcement->type) }}
                </span>
                <span class="announcement-date">
                    {{ $announcement->published_at ? $announcement->published_at->diffForHumans() : 'Recently' }}
                </span>
            </div>

            <h3 class="announcement-title">{{ $announcement->title }}</h3>

            <div class="announcement-content">{{ $announcement->content }}</div>

            @if($announcement->author || $announcement->expires_at)
                <div class="announcement-meta">
                    @if($announcement->author)
                        <span>Posted by {{ $announcement->author->userName }}</span>
                    @endif
                    @if($announcement->expires_at)
                        <span> · Expires {{ $announcement->expires_at->format('d M Y, g:i A') }}</span>
                    @endif
                </div>
            @endif
        </div>
    @empty
        <div class="empty-state">
            <div class="empty-state-icon">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
            </div>
            <h3>No Announcements</h3>
            <p>There are no active announcements at the moment. Check back later!</p>
        </div>
    @endforelse

    @if($announcements->hasPages())
        <div class="pagination-wrapper">
            {{ $announcements->links() }}
        </div>
    @endif
</div>

<style>
    .announcements-user-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem 1rem 5rem 1rem;
    }

    .announcements-header {
        text-align: center;
        padding: 2rem 0 3rem 0;
    }

    .announcements-header h1 {
        font-size: 2.25rem;
        font-weight: 700;
        color: #111827;
        margin: 0 0 0.75rem 0;
    }

    .announcements-header p {
        color: #6b7280;
        font-size: 1.125rem;
        margin: 0;
    }

    /* Announcement Card */
    .announcement-card {
        background: #fffdf5;
        border: 2px solid #C4932F;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08), 0 1px 2px rgba(0, 0, 0, 0.06);
    }

    .announcement-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
    }

    .announcement-type {
        display: inline-block;
        padding: 0.375rem 0.875rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.8125rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    .type-info {
        background: #e7f6ff;
        color: #0066cc;
    }

    .type-warning {
        background: #fff4e5;
        color: #ff6b00;
    }

    .type-success {
        background: #e7f6e7;
        color: #1a7f37;
    }

    .type-update {
        background: #f3e8ff;
        color: #7c3aed;
    }

    .announcement-date {
        font-size: 0.875rem;
        color: #9ca3af;
        font-weight: 500;
    }

    .announcement-title {
        font-size: 1.375rem;
        font-weight: 700;
        color: #111827;
        margin: 0 0 1rem 0;
        line-height: 1.4;
    }

    .announcement-content {
        color: #4b5563;
        line-height: 1.7;
        margin: 0 0 1rem 0;
        white-space: pre-wrap;
    }

    .announcement-meta {
        font-size: 0.875rem;
        color: #6b7280;
        padding-top: 0.875rem;
        border-top: 1px solid #e5e7eb;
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
        font-size: 1.5rem;
        font-weight: 600;
        color: #111827;
        margin: 0 0 0.75rem 0;
    }

    .empty-state p {
        color: #6b7280;
        font-size: 1rem;
        margin: 0;
    }

    /* Pagination */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
    }

    /* Mobile Responsive */
    @media (max-width: 640px) {
        .announcements-header h1 {
            font-size: 1.75rem;
        }

        .announcements-header p {
            font-size: 1rem;
        }

        .announcement-card {
            padding: 1.25rem;
        }

        .announcement-title {
            font-size: 1.125rem;
        }
    }
</style>

@endsection
