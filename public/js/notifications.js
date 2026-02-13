document.addEventListener('DOMContentLoaded', function() {
    const notificationBell = document.getElementById('notificationBell');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationBadge = document.getElementById('notificationBadge');
if (!notificationBadge) {
    console.error('Element with ID "notificationBadge" not found.');
}
    const notificationList = document.getElementById('notificationList');
    const viewAllNotifications = document.getElementById('viewAllNotifications');

    let unreadCount = 0;
    let notifications = [];
    let isDropdownOpen = false;

    // Toggle dropdown
    if (notificationBell) {
        notificationBell.addEventListener('click', function(e) {
            e.stopPropagation();
            isDropdownOpen = !isDropdownOpen;

            if (isDropdownOpen) {
                notificationDropdown.classList.add('active');
                loadNotifications();
            } else {
                notificationDropdown.classList.remove('active');
            }
        });
    } else {
        console.error('Element with ID "notificationBell" not found.');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (isDropdownOpen && notificationDropdown && notificationBell && !notificationDropdown.contains(e.target) && !notificationBell.contains(e.target)) {
            notificationDropdown.classList.remove('active');
            isDropdownOpen = false;
        }
    });

    // Load notifications
    async function loadNotifications() {
        try {
            const response = await fetch('/notifications');
            const data = await response.json();

            notifications = data.notifications;
            renderNotifications(notifications);
        } catch (error) {
            console.error('Error loading notifications:', error);
            if (notificationList) {
                notificationList.innerHTML = '<div class="notification-empty">Error loading notifications</div>';
            }
        }
    }

    // Render notifications
    function renderNotifications(notificationsData) {
        if (!notificationList) return;

        if (notificationsData.length === 0) {
            notificationList.innerHTML = '<div class="notification-empty">No new notifications</div>';
            return;
        }

        notificationList.innerHTML = notificationsData.map(notification => {
            const icon = getNotificationIcon(notification.type);
            const unreadClass = 'unread';
            const link = notification.data?.link || '';

            return `
                <div class="notification-item ${unreadClass}" data-id="${notification.id}" data-link="${link}">
                    <div class="notification-icon ${icon.class}">${icon.emoji}</div>
                    <div class="notification-content">
                        <div class="notification-message">${notification.message}</div>
                        <div class="notification-time">${notification.created_at}</div>
                    </div>
                </div>
            `;
        }).join('');

        // Add click handlers to notification items
        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', function() {
                const notificationId = this.dataset.id;
                const link = this.dataset.link;
                markAsRead(notificationId);
                handleNotificationClick(notifications.find(n => n.id === notificationId), link);
            });
        });
    }

    // Get notification icon based on type
    function getNotificationIcon(type) {
        const icons = {
            'buddy_request': { emoji: '👋', class: 'buddy' },
            'buddy_request_response': { emoji: '✅', class: 'buddy' },
            'itinerary_updated': { emoji: '✈️', class: 'trip' },
            'new_trip_joiner': { emoji: '🎉', class: 'trip' },
            'upcoming_trip_reminder': { emoji: '⏰', class: 'reminder' },
            'new_message': { emoji: '💬', class: 'buddy' }
        };

        return icons[type] || { emoji: '🔔', class: 'buddy' };
    }

    // Mark notification as read
    async function markAsRead(notificationId) {
        try {
            await fetch(`/notifications/${notificationId}/read`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                }
            });

            // Update UI
            const item = document.querySelector(`.notification-item[data-id="${notificationId}"]`);
            if (item) {
                item.classList.remove('unread');
            }

            // Update badge
            await updateUnreadCount();
        } catch (error) {
            console.error('Error marking notification as read:', error);
        }
    }

    // Update unread count
    async function updateUnreadCount() {
        try {
            const response = await fetch('/notifications/unread-count');
            const data = await response.json();
            unreadCount = data.count;
            updateBadge();
        } catch (error) {
            console.error('Error updating unread count:', error);
        }
    }

    // Update badge display
    function updateBadge() {
        if (!notificationBadge) return;
        
        if (unreadCount > 0) {
            notificationBadge.textContent = unreadCount > 99 ? '99+' : unreadCount;
            notificationBadge.style.display = 'flex';
        } else {
            notificationBadge.style.display = 'none';
        }
    }

    // Handle notification click - navigate to relevant page
    function handleNotificationClick(notification, link) {
        if (!notification) return;

        const data = notification.data;
        let url = link && link.length > 0 ? link : null;

        // Fallback to type-based routing if no link
        if (!url) {
            switch(data.type) {
                case 'buddy_request':
                case 'buddy_request_response':
                    url = '/my-friends';
                    break;
                case 'itinerary_updated':
                case 'new_trip_joiner':
                case 'upcoming_trip_reminder':
                    url = '/my-trips';
                    break;
                case 'new_message':
                    url = `/messages/${data.sender_id}`;
                    break;
            }
        }

        if (url) {
            window.location.href = url;
        }
    }

    // Initial load of unread count
    updateUnreadCount();

    // Poll for new notifications every 30 seconds
    setInterval(updateUnreadCount, 30000);
});
