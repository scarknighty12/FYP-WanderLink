<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Notifications\NewMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Display list of all conversations.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Get all user IDs the current user has exchanged messages with
        $sentToIds = $user->sentMessages()->pluck('receiver_id');
        $receivedFromIds = $user->receivedMessages()->pluck('sender_id');
        $contactUserIds = $sentToIds->merge($receivedFromIds)->unique();

        if ($contactUserIds->isEmpty()) {
            return view('user.messages_inbox', [
                'conversations' => collect(),
                'currentUser' => $user,
            ]);
        }

        // Get conversation partners with their last message and unread counts
        $conversations = User::whereIn('id', $contactUserIds)
            ->get()
            ->map(function ($contact) use ($user) {
                $lastMessage = $user->lastMessageWith($contact->id);
                $unreadCount = Message::where('sender_id', $contact->id)
                    ->where('receiver_id', $user->id)
                    ->whereNull('read_at')
                    ->count();

                return (object)[
                    'user' => $contact,
                    'last_message' => $lastMessage,
                    'unread_count' => $unreadCount,
                ];
            })
            ->sortByDesc(function ($conversation) {
                return $conversation->last_message?->created_at ?? now()->subYears(100);
            })
            ->values();

        return view('user.messages_inbox', [
            'conversations' => $conversations,
            'currentUser' => $user,
        ]);
    }

    /**
     * Show conversation with a specific user.
     */
    public function show(Request $request, $userId)
    {
        $user = Auth::user();
        $otherUser = User::findOrFail($userId);

        // Mark received messages as read
        Message::where('sender_id', $userId)
            ->where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        // Get conversation messages
        $messages = Message::between($user->id, $userId)
            ->with('sender', 'receiver')
            ->orderBy('created_at', 'asc')
            ->get();

        // Return JSON for AJAX or view for direct access
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'messages' => $messages->map(function ($msg) {
                    return [
                        'id' => $msg->id,
                        'content' => $msg->content,
                        'sender_id' => $msg->sender_id,
                        'receiver_id' => $msg->receiver_id,
                        'created_at' => $msg->created_at->format('M d, Y • g:i A'),
                        'is_sent' => $msg->sender_id === auth()->id(),
                        'is_read' => !is_null($msg->read_at),
                    ];
                }),
                'other_user' => [
                    'id' => $otherUser->id,
                    'name' => $otherUser->userName,
                    'avatar' => $otherUser->profileImg
                        ? asset('storage/' . $otherUser->profileImg)
                        : 'https://ui-avatars.com/api/?background=F6D77A&color=3A2A00&name=' . urlencode($otherUser->userName),
                ],
            ]);
        }

        return view('user.messages_conversation', [
            'otherUser' => $otherUser,
            'messages' => $messages,
            'currentUser' => $user,
        ]);
    }

    /**
     * Store a new message.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'receiver_id' => 'required|integer|exists:users,id|different:' . auth()->id(),
            'content' => 'required|string|max:5000',
        ]);

        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $validated['receiver_id'],
            'content' => $validated['content'],
        ]);

        $message->load('sender', 'receiver');

        $message->receiver->notify(new NewMessage($message));

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'content' => $message->content,
                'sender_id' => $message->sender_id,
                'receiver_id' => $message->receiver_id,
                'created_at' => $message->created_at->format('M d, Y • g:i A'),
                'is_sent' => true,
                'is_read' => false,
            ],
        ]);
    }

    /**
     * Get new messages (AJAX polling endpoint).
     */
    public function poll(Request $request)
    {
        $user = Auth::user();
        $lastMessageId = $request->input('last_message_id', 0);
        $conversationUserId = $request->input('conversation_user_id');

        // Get new messages
        $query = Message::where('id', '>', $lastMessageId)
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            });

        if ($conversationUserId) {
            $query->where(function ($q) use ($user, $conversationUserId) {
                $q->where('sender_id', $user->id)->where('receiver_id', $conversationUserId)
                  ->orWhere('sender_id', $conversationUserId)->where('receiver_id', $user->id);
            });
        }

        $newMessages = $query->with('sender', 'receiver')->get();

        // Calculate total unread count
        $totalUnread = $user->receivedMessages()->whereNull('read_at')->count();

        return response()->json([
            'has_new' => $newMessages->count() > 0,
            'messages' => $newMessages->map(function ($msg) use ($user) {
                return [
                    'id' => $msg->id,
                    'content' => $msg->content,
                    'sender_id' => $msg->sender_id,
                    'receiver_id' => $msg->receiver_id,
                    'created_at' => $msg->created_at->format('M d, Y • g:i A'),
                    'is_sent' => $msg->sender_id === $user->id,
                    'is_read' => !is_null($msg->read_at),
                ];
            }),
            'total_unread' => $totalUnread,
        ]);
    }

    /**
     * Search users to start a new conversation.
     */
    public function searchUsers(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
        ]);

        $query = User::where('userRole', 'User')
            ->where('id', '!=', auth()->id());

        if (!empty($validated['search'])) {
            $query->where('userName', 'like', '%' . $validated['search'] . '%');
        }

        $users = $query->limit(20)->get()->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->userName,
                'avatar' => $user->profileImg
                    ? asset('storage/' . $user->profileImg)
                    : 'https://ui-avatars.com/api/?background=F6D77A&color=3A2A00&name=' . urlencode($user->userName),
            ];
        });

        return response()->json(['users' => $users]);
    }

    /**
     * Delete a message.
     */
    public function destroy(Message $message)
    {
        if ($message->sender_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $message->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Delete entire conversation with a user.
     */
    public function deleteConversation($userId)
    {
        $user = Auth::user();

        // Verify the user exists
        User::findOrFail($userId);

        // Delete all messages in the conversation
        Message::where(function ($query) use ($user, $userId) {
            $query->where('sender_id', $user->id)->where('receiver_id', $userId)
                  ->orWhere('sender_id', $userId)->where('receiver_id', $user->id);
        })->delete();

        return response()->json(['success' => true, 'message' => 'Conversation deleted successfully']);
    }
}
