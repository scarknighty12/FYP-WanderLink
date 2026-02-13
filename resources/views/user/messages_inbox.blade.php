@extends('layouts.sidebar')

@section('content')
<div class="messages-container">
    <!-- Header -->
    <div class="messages-header">
        <h1 class="messages-title">Messages</h1>
        <button class="new-chat-btn" onclick="openNewChatModal()">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M11 9H4a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h7M15 9h7a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-7M4 11v8a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1v-8M8 5v3M8 8h4"/>
            </svg>
            New Message
        </button>
    </div>

    @forelse($conversations as $conversation)
        <a href="{{ route('messages.show', $conversation->user->id) }}"
           class="conversation-card"
           data-user-id="{{ $conversation->user->id }}">
            <div class="conversation-avatar">
                @if($conversation->user->profileImg)
                    <img src="{{ asset('storage/' . $conversation->user->profileImg) }}"
                         alt="{{ $conversation->user->userName }}">
                @else
                    <div class="avatar-placeholder">
                        <span class="avatar-shortname">{{ strtoupper(substr($conversation->user->userName, 0, 1)) }}</span>
                    </div>
                @endif
                @if($conversation->unread_count > 0)
                    <span class="unread-badge">{{ $conversation->unread_count }}</span>
                @endif
            </div>

            <div class="conversation-content">
                <div class="conversation-header-row">
                    <h3 class="conversation-name">{{ $conversation->user->userName }}</h3>
                    <div class="conversation-actions">
                        <span class="conversation-time">
                            @if($conversation->last_message)
                                {{ $conversation->last_message->created_at->diffForHumans() }}
                            @endif
                        </span>
                        <button class="delete-conversation-btn" 
                                onclick="deleteConversation(event, {{ $conversation->user->id }})"
                                title="Delete conversation">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                <line x1="14" y1="11" x2="14" y2="17"></line>
                            </svg>
                        </button>
                    </div>
                </div>
                <p class="conversation-preview">
                    @if($conversation->last_message)
                        @if($conversation->last_message->sender_id === $currentUser->id)
                            You:
                        @endif
                        {{ Illuminate\Support\Str::limit($conversation->last_message->content, 60) }}
                    @else
                        No messages yet
                    @endif
                </p>
            </div>
        </a>
    @empty
        <div class="empty-messages">
            <div class="empty-icon">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
            </div>
            <h3>No messages yet</h3>
            <p>Start a conversation with other travelers!</p>
            <button class="start-chat-btn" onclick="openNewChatModal()">
                Start Chatting
            </button>
        </div>
    @endforelse
</div>

<!-- New Chat Modal -->
<div id="newChatModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Start New Conversation</h2>
            <button class="close-btn" onclick="closeNewChatModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="search-container">
                <div class="search-box">
                    <img src="{{ asset('images/icons/search.svg') }}" alt="Search" class="search-icon">
                    <input type="text"
                           id="userSearchInput"
                           class="search-input"
                           placeholder="Search users by name..."
                           autocomplete="off">
                </div>
            </div>
            <div id="userSearchResults" class="user-search-results"></div>
        </div>
    </div>
</div>

<script>
let searchDebounceTimer;

function openNewChatModal() {
    document.getElementById('newChatModal').style.display = 'flex';
    document.getElementById('userSearchInput').focus();
}

function closeNewChatModal() {
    document.getElementById('newChatModal').style.display = 'none';
    document.getElementById('userSearchResults').innerHTML = '';
}

// Search users with debounce
document.getElementById('userSearchInput')?.addEventListener('input', function(e) {
    clearTimeout(searchDebounceTimer);
    const search = e.target.value.trim();

    if (search.length < 2) {
        document.getElementById('userSearchResults').innerHTML = '';
        return;
    }

    searchDebounceTimer = setTimeout(() => {
        searchUsers(search);
    }, 300);
});

async function searchUsers(query) {
    try {
        const response = await fetch(`/messages/search/users?search=${encodeURIComponent(query)}`, {
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        const data = await response.json();
        displaySearchResults(data.users);
    } catch (error) {
        console.error('Error searching users:', error);
    }
}

function displaySearchResults(users) {
    const container = document.getElementById('userSearchResults');

    if (users.length === 0) {
        container.innerHTML = '<p class="no-results">No users found</p>';
        return;
    }

    container.innerHTML = users.map(user => `
        <a href="/messages/${user.id}" class="user-result-item">
            <div class="user-result-avatar">
                <img src="${user.avatar}" alt="${user.name}">
            </div>
            <span class="user-result-name">${user.name}</span>
        </a>
    `).join('');
}

// Close modal on outside click
document.getElementById('newChatModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeNewChatModal();
    }
});

// Delete conversation function
async function deleteConversation(event, userId) {
    event.preventDefault();
    event.stopPropagation();

    if (!confirm('Are you sure you want to delete this conversation? This action cannot be undone.')) {
        return;
    }

    try {
        const response = await fetch(`/messages/${userId}/conversation`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        });

        if (response.ok) {
            // Remove the conversation card from the UI
            const card = event.target.closest('.conversation-card');
            if (card) {
                card.remove();
            }
            
            // Check if there are any conversations left
            const container = document.querySelector('.messages-container');
            if (container && container.querySelectorAll('.conversation-card').length === 0) {
                location.reload();
            }
        } else {
            alert('Failed to delete conversation. Please try again.');
        }
    } catch (error) {
        console.error('Error deleting conversation:', error);
        alert('An error occurred while deleting the conversation.');
    }
}
</script>

<style>
.messages-container {
    max-width: 800px;
    margin: 0 auto;
}

.messages-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.messages-title {
    font-size: 2rem;
    font-weight: 700;
    color: #754C00;
    margin: 0;
}

.new-chat-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.25rem;
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}

.new-chat-btn:hover {
    background: linear-gradient(135deg, #D97706 0%, #B45309 100%);
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(245, 158, 11, 0.4);
}

.conversation-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.25rem;
    background: white;
    border-radius: 16px;
    border: 2px solid #F6D77A;
    margin-bottom: 1rem;
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.conversation-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    border-color: #D97706;
}

.conversation-avatar {
    position: relative;
    width: 60px;
    height: 60px;
    flex-shrink: 0;
}

.conversation-avatar img,
.conversation-avatar .avatar-placeholder {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

.avatar-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    color: white;
}

.avatar-shortname {
    font-weight: 700;
    font-size: 22px;
}

.unread-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    background: #EF4444;
    color: white;
    font-size: 0.75rem;
    font-weight: 700;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid white;
}

.conversation-content {
    flex: 1;
    min-width: 0;
}

.conversation-header-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.25rem;
}

.conversation-actions {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.conversation-name {
    font-size: 1.125rem;
    font-weight: 700;
    color: #111827;
    margin: 0;
}

.conversation-time {
    font-size: 0.8125rem;
    color: #9CA3AF;
    flex-shrink: 0;
    min-width: max-content;
}

.delete-conversation-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border: none;
    background: transparent;
    color: #9CA3AF;
    cursor: pointer;
    border-radius: 8px;
    transition: all 0.2s ease;
    padding: 0;
    flex-shrink: 0;
}

.delete-conversation-btn:hover {
    background: #FEE2E2;
    color: #EF4444;
}

.conversation-preview {
    font-size: 0.9375rem;
    color: #6B7280;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.empty-messages {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 20px;
    border: 2px dashed #D6A646;
}

.empty-icon {
    color: #F59E0B;
    margin-bottom: 1rem;
}

.empty-messages h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #111827;
    margin: 0 0 0.5rem 0;
}

.empty-messages p {
    color: #6B7280;
    margin: 0 0 1.5rem 0;
}

.start-chat-btn {
    padding: 0.875rem 2rem;
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.start-chat-btn:hover {
    background: linear-gradient(135deg, #D97706 0%, #B45309 100%);
    transform: translateY(-1px);
}

/* Modal Styles */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.modal-content {
    background: white;
    width: 90%;
    max-width: 500px;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid #E5E7EB;
}

.modal-header h2 {
    font-size: 1.25rem;
    font-weight: 700;
    color: #111827;
    margin: 0;
}

.close-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: none;
    background: #F3F4F6;
    font-size: 1.5rem;
    color: #6B7280;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.close-btn:hover {
    background: #E5E7EB;
    color: #111827;
}

.modal-body {
    padding: 1.5rem;
}

.search-container {
    margin-bottom: 1rem;
}

.search-box {
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    border: 2px solid #D6A646;
    border-radius: 12px;
    background: #FFFBEB;
}

.search-box:focus-within {
    border-color: #F59E0B;
    background: white;
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
}

.search-icon {
    width: 20px;
    height: 20px;
    margin-right: 0.75rem;
    opacity: 0.5;
}

.search-input {
    flex: 1;
    border: none;
    background: transparent;
    font-size: 1rem;
    font-family: inherit;
    outline: none;
}

.user-search-results {
    margin-top: 1rem;
    max-height: 300px;
    overflow-y: auto;
}

.user-result-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.2s ease;
}

.user-result-item:hover {
    background: #FEF3C7;
}

.user-result-avatar {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
}

.user-result-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

.user-result-name {
    font-weight: 600;
    color: #111827;
}

.no-results {
    text-align: center;
    color: #9CA3AF;
    padding: 1rem;
}
</style>
@endsection
