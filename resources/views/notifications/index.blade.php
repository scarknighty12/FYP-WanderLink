@extends('layouts.sidebar')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/utils/notifications.css') }}">
<style>
    .notifications-page {
        padding: 2rem;
        max-width: 800px;
        margin: 0 auto;
    }

    .notifications-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .notifications-header h1 {
        font-size: 1.75rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .mark-all-read-page-btn {
        background: #3b82f6;
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        cursor: pointer;
        font-size: 0.875rem;
        transition: background 0.2s;
    }

    .mark-all-read-page-btn:hover {
        background: #2563eb;
    }

    .notification-item-page {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        background: white;
        border-radius: 0.75rem;
        margin-bottom: 0.75rem;
        cursor: pointer;
        transition: background 0.2s;
        border: 1px solid #e5e7eb;
    }

    .notification-item-page:hover {
        background: #f9fafb;
    }

    .notification-item-page.unread {
        background: #eff6ff;
        border-color: #3b82f6;
    }

    .notification-icon-page {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .notification-icon-page.buddy {
        background: #dbeafe;
    }

    .notification-icon-page.trip {
        background: #fef3c7;
    }

    .notification-icon-page.reminder {
        background: #fce7f3;
    }

    .notification-content-page {
        flex: 1;
    }

    .notification-message-page {
        color: #1f2937;
        font-size: 0.95rem;
        margin-bottom: 0.25rem;
    }

    .notification-item-page.unread .notification-message-page {
        font-weight: 600;
    }

    .notification-time-page {
        color: #6b7280;
        font-size: 0.85rem;
    }

    .notification-empty-page {
        text-align: center;
        padding: 3rem;
        color: #6b7280;
    }

    .notification-empty-page svg {
        width: 64px;
        height: 64px;
        margin-bottom: 1rem;
        color: #9ca3af;
    }

    .pagination-container {
        margin-top: 2rem;
        display: flex;
        justify-content: center;
    }

    .pagination-container .pagination {
        display: flex;
        gap: 0.5rem;
    }

    .pagination-container .page-link {
        padding: 0.5rem 1rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.375rem;
        color: #374151;
        text-decoration: none;
    }

    .pagination-container .page-item.active .page-link {
        background: #3b82f6;
        color: white;
        border-color: #3b82f6;
    }
</style>
@endsection

@section('content')
<div class="notifications-page">
    <div class="notifications-header">
        <h1>All Notifications</h1>
        <button id="markAllReadPageBtn" class="mark-all-read-page-btn">Mark all as read</button>
    </div>

    <div id="notificationsListPage">
        @if($notifications->count() > 0)
            @foreach($notifications as $notification)
                @php
                    $data = $notification->data;
                    $type = $data['type'] ?? 'notification';
                    $message = $data['message'] ?? 'You have a notification';
                    $isUnread = is_null($notification->read_at);
                    $icon = match($type) {
                        'buddy_request' => ['emoji' => '👋', 'class' => 'buddy'],
                        'buddy_request_response' => ['emoji' => '✅', 'class' => 'buddy'],
                        'itinerary_updated' => ['emoji' => '✈️', 'class' => 'trip'],
                        'new_trip_joiner' => ['emoji' => '🎉', 'class' => 'trip'],
                        'upcoming_trip_reminder' => ['emoji' => '⏰', 'class' => 'reminder'],
                        default => ['emoji' => '🔔', 'class' => 'buddy']
                    };
                @endphp

                <div class="notification-item-page {{ $isUnread ? 'unread' : '' }}" data-id="{{ $notification->id }}">
                    <div class="notification-icon-page {{ $icon['class'] }}">
                        {{ $icon['emoji'] }}
                    </div>
                    <div class="notification-content-page">
                        <div class="notification-message-page">{{ $message }}</div>
                        <div class="notification-time-page">{{ $notification->created_at->diffForHumans() }}</div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="notification-empty-page">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C10.3431 2 9 3.34315 9 5V6.17071C6.16528 6.89536 4 9.34683 4 12.2V17L2 19V20H22V19L20 17V12.2C20 9.34683 17.8347 6.89536 15 6.17071V5C15 3.34315 13.6569 2 12 2ZM12 4C12.5523 4 13 4.44772 13 5V6H11V5C11 4.44772 11.4477 4 12 4ZM12 22C13.1046 22 14 21.1046 14 20H10C10 21.1046 10.8954 22 12 22Z" fill="currentColor"/>
                </svg>
                <p>No notifications yet</p>
            </div>
        @endif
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
    const markAllReadPageBtn = document.getElementById('markAllReadPageBtn');

    // Mark all as read
    markAllReadPageBtn.addEventListener('click', async function() {
        try {
            const response = await fetch('/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                }
            });

            if (response.ok) {
                // Remove unread styling from all items
                document.querySelectorAll('.notification-item-page.unread').forEach(item => {
                    item.classList.remove('unread');
                });
            }
        } catch (error) {
            console.error('Error marking all as read:', error);
        }
    });

    // Handle notification click
    document.querySelectorAll('.notification-item-page').forEach(item => {
        item.addEventListener('click', async function() {
            const notificationId = this.dataset.id;

            // Mark as read if unread
            if (this.classList.contains('unread')) {
                try {
                    await fetch(`/notifications/${notificationId}/read`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                        }
                    });
                    this.classList.remove('unread');
                } catch (error) {
                    console.error('Error marking notification as read:', error);
                }
            }
        });
    });
});
</script>
@endpush
