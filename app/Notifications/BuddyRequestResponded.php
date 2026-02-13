<?php

namespace App\Notifications;

use App\Models\BuddyRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class BuddyRequestResponded extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly BuddyRequest $buddyRequest,
        public readonly string $response
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        $action = $this->response === 'approved' ? 'approved' : 'rejected';
        return [
            'type' => 'buddy_request_response',
            'buddy_request_id' => $this->buddyRequest->id,
            'responder_id' => $this->buddyRequest->receiver_id,
            'responder_name' => $this->buddyRequest->receiver->userName,
            'status' => $this->response,
            'message' => "{$this->buddyRequest->receiver->userName} {$action} your buddy request",
            'link' => route('user.friends'),
        ];
    }
}