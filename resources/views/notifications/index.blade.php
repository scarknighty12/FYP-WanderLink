@extends('layouts.sidebar')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/utils/notifications.css') }}">
<style>
    .notifications-page {
        padding: 1.5rem 1rem;
        max-width: 800px;
        margin: 0 auto;
    }

    .notifications-header {
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
    }

    .notifications-header h1 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #3A2A00;
        margin: 0;
    }

    .notifications-header p {
        color: #666;
        margin-top: 0.35rem;
        font-size: 0.95rem;
    }

    .notifications-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .notification-item-page {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        background: white;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid #e5e5e5;
        position: relative;
        overflow: hidden;
    }

    .notification-item-page:hover {
        transform: translateY(-2px);
        border-color: #D6A646;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .notification-item-page.unread {
        background: #FFFBF0;
        border-color: #F6D77A;
    }

    .notification-item-page.unread::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: #D6A646;
    }

    .notification-icon-page {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .notification-icon-page.buddy {
        background: #FEF3C7;
    }

    .notification-icon-page.trip {
        background: #DBEAFE;
    }

    .notification-icon-page.reminder {
        background: #FCE7F3;
    }

    .notification-content-page {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
    }

    .notification-message-page {
        color: #1F2937;
        font-size: 0.95rem;
        line-height: 1.4;
        margin-bottom: 0.25rem;
    }

    .notification-item-page.unread .notification-message-page {
        font-weight: 600;
        color: #3A2A00;
    }

    .notification-time-page {
        color: #9CA3AF;
        font-size: 0.8rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .notification-empty-page {
        text-align: center;
        padding: 3rem 1.5rem;
        background: white;
        border-radius: 16px;
        border: 2px dashed #D6A646;
    }

    .notification-empty-page svg {
        width: 60px;
        height: 60px;
        margin-bottom: 1rem;
        color: #F6D77A;
    }

    .notification-empty-page p {
        font-size: 1.1rem;
        color: #3A2A00;
        font-weight: 500;
    }

    .pagination-container {
        margin-top: 2rem;
        display: flex;
        justify-content: center;
    }

    .pagination-container .pagination {
        display: flex;
        gap: 0.5rem;
        list-style: none;
        padding: 0;
    }

    .pagination-container .page-link {
        padding: 0.6rem 1rem;
        border: 1px solid #DDD;
        border-radius: 8px;
        color: #3A2A00;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.2s;
        background: white;
    }

    .pagination-container .page-item.active .page-link {
        background: #3A2A00;
        color: white;
        border-color: #3A2A00;
    }

    .pagination-container .page-link:hover:not(.active) {
        border-color: #D6A646;
        color: #D6A646;
    }
</style>
@endsection

@section('content')
<div class="notifications-page">
    <div class="notifications-header">
        <h1>Notifications</h1>
        <p>Stay updated with your travel buddies and trip activities</p>
    </div>

    <div id="notificationsListPage" class="notifications-list">
        @forelse($notifications as $notification)
            @php
                $data = $notification->data;
                $type = $data['type'] ?? 'notification';
                $message = $data['message'] ?? 'You have a notification';
                $isUnread = is_null($notification->read_at);
                $link = $data['link'] ?? null;
                $icon = match($type) {
                    'buddy_request' => ['emoji' => '👋', 'class' => 'buddy'],
                    'buddy_request_response' => ['emoji' => '✨', 'class' => 'buddy'],
                    'itinerary_updated' => ['emoji' => '🗺️', 'class' => 'trip'],
                    'new_trip_joiner' => ['emoji' => '🎉', 'class' => 'trip'],
                    'upcoming_trip_reminder' => ['emoji' => '⏰', 'class' => 'reminder'],
                    'new_message' => ['emoji' => '💬', 'class' => 'buddy'],
                    'user_warning' => ['emoji' => '⚠️', 'class' => 'reminder'],
                    default => ['emoji' => '🔔', 'class' => 'buddy']
                };
            @endphp

            <div class="notification-item-page {{ $isUnread ? 'unread' : '' }}" data-id="{{ $notification->id }}" data-link="{{ $link ?? '' }}">
                <div class="notification-icon-page {{ $icon['class'] }}">
                    {{ $icon['emoji'] }}
                </div>
                <div class="notification-content-page">
                    <div class="notification-message-page">{{ $message }}</div>
                    <div class="notification-time-page">
                        <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $notification->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>
        @empty
            <div class="notification-empty-page">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0M3.124 7.5A8.969 8.969 0 015.292 3m13.416 0a8.969 8.969 0 012.168 4.5" />
                </svg>
                <p>All caught up! No new notifications.</p>
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div class="pagination-container">
            {{ $notifications->appends([])->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle notification click
    document.querySelectorAll('.notification-item-page').forEach(item => {
        item.addEventListener('click', async function() {
            const notificationId = this.dataset.id;
            const link = this.dataset.link;

            // Mark as read if unread
            if (this.classList.contains('unread')) {
                try {
                    const response = await fetch(`/notifications/${notificationId}/read`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                        }
                    });

                    if (response.ok) {
                        this.classList.remove('unread');
                    }
                } catch (error) {
                    console.error('Error marking notification as read:', error);
                }
            }

            // Navigate to link if available
            if (link && link.length > 0) {
                window.location.href = link;
            }
        });
    });
});
</script>
@endpush
