<?php

namespace App\Notifications;

use App\Models\BuddyRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class BuddyRequestReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly BuddyRequest $buddyRequest
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type' => 'buddy_request',
            'buddy_request_id' => $this->buddyRequest->id,
            'sender_id' => $this->buddyRequest->sender_id,
            'sender_name' => $this->buddyRequest->sender->userName,
            'status' => $this->buddyRequest->status,
            'message' => "{$this->buddyRequest->sender->userName} sent you a buddy request",
            'link' => route('buddy.requests'),
        ];
    }
}