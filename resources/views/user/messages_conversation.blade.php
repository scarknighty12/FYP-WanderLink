@extends('layouts.sidebar')

@section('content')
<div class="chat-container">
    <!-- Chat Header -->
    <div class="chat-header">
        <a href="{{ route('messages.index') }}" class="back-btn">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M15 18l-6-6 6-6"/>
            </svg>
            Back
        </a>

        <div class="chat-user-info">
            @if($otherUser->profileImg)
                <img src="{{ asset('storage/' . $otherUser->profileImg) }}"
                     alt="{{ $otherUser->userName }}"
                     class="chat-header-avatar">
            @else
                <div class="avatar-placeholder chat-header-avatar">
                    <span class="avatar-shortname">{{ strtoupper(substr($otherUser->userName, 0, 1)) }}</span>
                </div>
            @endif
            <h2 class="chat-header-name">{{ $otherUser->userName }}</h2>
        </div>
    </div>

    <!-- Messages Area -->
    <div class="chat-messages" id="chatMessages">
        @php
            $lastDate = null;
        @endphp

        @forelse($messages as $message)
            @php
                $messageDate = $message->created_at->format('F j, Y');
                $isSent = $message->sender_id === $currentUser->id;
            @endphp

            @if($messageDate !== $lastDate)
                @if($lastDate !== null)
                    </div>
                @endif
                <div class="chat-date-divider">{{ $messageDate }}</div>
                <div class="chat-day-group">
            @endif

            <div class="chat-message {{ $isSent ? 'sent' : 'received' }}" data-message-id="{{ $message->id }}">
                <div class="message-bubble">
                    <p class="message-text">{{ $message->content }}</p>
                    <span class="message-time">
                        {{ $message->created_at->format('g:i A') }}
                        @if($isSent && $message->read_at)
                            <span class="read-indicator"> ✓✓</span>
                        @endif
                    </span>
                </div>
            </div>

            @php
                $lastDate = $messageDate;
            @endphp
        @empty
            <div class="no-messages-placeholder">
                <p>No messages yet. Start the conversation!</p>
            </div>
        @endforelse

        @if($lastDate !== null)
            </div>
        @endif
    </div>

    <!-- Message Input -->
    <div class="chat-input-area">
        <form id="messageForm" class="message-form">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $otherUser->id }}">
            <div class="input-wrapper">
                <textarea
                    id="messageInput"
                    name="content"
                    class="message-textarea"
                    placeholder="Type your message..."
                    rows="1"
                    required></textarea>
                <button type="submit" class="send-btn">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let lastMessageId = {{ $messages->last()?->id ?? 0 }};
let pollingInterval;
const currentUserId = {{ $otherUser->id }};

// Auto-scroll to bottom on load
document.addEventListener('DOMContentLoaded', function() {
    scrollToBottom();
    startPolling();

    // Auto-resize textarea
    const textarea = document.getElementById('messageInput');
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
});

// Send message
document.getElementById('messageForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const content = formData.get('content').trim();

    if (!content) return;

    const submitBtn = this.querySelector('.send-btn');
    submitBtn.disabled = true;

    try {
        const response = await fetch('/messages', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            // Add message to chat
            addMessageToChat(data.message);

            // Clear input
            document.getElementById('messageInput').value = '';
            document.getElementById('messageInput').style.height = 'auto';

            // Update last message ID
            lastMessageId = data.message.id;
        }
    } catch (error) {
        console.error('Error sending message:', error);
    } finally {
        submitBtn.disabled = false;
    }
});

// Polling for new messages
function startPolling() {
    // Poll every 3 seconds
    pollingInterval = setInterval(pollMessages, 3000);
}

async function pollMessages() {
    try {
        const response = await fetch(`/messages/poll?last_message_id=${lastMessageId}&conversation_user_id=${currentUserId}`, {
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        const data = await response.json();

        if (data.has_new) {
            data.messages.forEach(msg => {
                addMessageToChat(msg);
                lastMessageId = Math.max(lastMessageId, msg.id);
            });
        }
    } catch (error) {
        console.error('Polling error:', error);
    }
}

function addMessageToChat(message) {
    const chatMessages = document.getElementById('chatMessages');

    // Remove placeholder if exists
    const placeholder = chatMessages.querySelector('.no-messages-placeholder');
    if (placeholder) {
        placeholder.remove();
    }

    const messageEl = document.createElement('div');
    messageEl.className = `chat-message ${message.is_sent ? 'sent' : 'received'}`;
    messageEl.dataset.messageId = message.id;

    messageEl.innerHTML = `
        <div class="message-bubble">
            <p class="message-text">${escapeHtml(message.content)}</p>
            <span class="message-time">${message.created_at}</span>
        </div>
    `;

    chatMessages.appendChild(messageEl);
    scrollToBottom();
}

function scrollToBottom() {
    const chatMessages = document.getElementById('chatMessages');
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Stop polling when leaving page
window.addEventListener('beforeunload', function() {
    if (pollingInterval) {
        clearInterval(pollingInterval);
    }
});
</script>

<style>
.chat-container {
    display: flex;
    flex-direction: column;
    height: calc(100vh - 60px);
    max-width: 800px;
    margin: 0 auto;
    background: white;
    border-radius: 20px;
    border: 2px solid #D6A646;
    overflow: hidden;
}

.chat-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.25rem;
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    border-bottom: 2px solid #D6A646;
}

.back-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s ease;
}

.back-btn:hover {
    background: rgba(255, 255, 255, 0.3);
}

.chat-user-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.chat-header-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid white;
}

.chat-header-name {
    font-size: 1.125rem;
    font-weight: 700;
    color: white;
    margin: 0;
}

.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 1.25rem;
    background: #FFFBEB;
}

.chat-date-divider {
    text-align: center;
    margin: 1rem 0;
    font-size: 0.875rem;
    font-weight: 600;
    color: #9CA3AF;
}

.chat-day-group {
    margin-bottom: 1rem;
}

.chat-message {
    display: flex;
    margin-bottom: 0.75rem;
}

.chat-message.sent {
    justify-content: flex-end;
}

.chat-message.received {
    justify-content: flex-start;
}

.message-bubble {
    max-width: 70%;
    padding: 0.75rem 1rem;
    border-radius: 18px;
    word-wrap: break-word;
}

.chat-message.sent .message-bubble {
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    color: white;
    border-bottom-right-radius: 4px;
}

.chat-message.received .message-bubble {
    background: #F6D77A;
    color: #1F2937;
    border: 2px solid #D6A646;
    border-bottom-left-radius: 4px;
}

.message-text {
    margin: 0 0 0.25rem 0;
    line-height: 1.5;
    white-space: pre-wrap;
}

.message-time {
    font-size: 0.75rem;
    opacity: 0.8;
    display: block;
    margin-top: 0.25rem;
}

.read-indicator {
    opacity: 0.9;
}

.chat-input-area {
    padding: 1rem 1.25rem;
    background: white;
    border-top: 2px solid #D6A646;
}

.message-form {
    display: flex;
    gap: 0.75rem;
}

.input-wrapper {
    display: flex;
    gap: 0.5rem;
    flex: 1;
    align-items: flex-end;
}

.message-textarea {
    flex: 1;
    padding: 0.75rem 1rem;
    border: 2px solid #D6A646;
    border-radius: 20px;
    background: #FFFBEB;
    font-size: 1rem;
    font-family: inherit;
    resize: none;
    max-height: 120px;
    min-height: 44px;
    overflow-y: auto;
}

.message-textarea:focus {
    outline: none;
    border-color: #F59E0B;
    background: white;
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
}

.send-btn {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    color: white;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    flex-shrink: 0;
}

.send-btn:hover:not(:disabled) {
    background: linear-gradient(135deg, #D97706 0%, #B45309 100%);
    transform: scale(1.05);
}

.send-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.no-messages-placeholder {
    text-align: center;
    padding: 3rem 1rem;
    color: #9CA3AF;
}

@media (max-width: 640px) {
    .chat-container {
        height: calc(100vh - 40px);
        border-radius: 12px;
    }

    .message-bubble {
        max-width: 85%;
    }
}
</style>
@endsection
