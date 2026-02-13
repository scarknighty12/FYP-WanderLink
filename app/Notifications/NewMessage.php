<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewMessage extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Message $message
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        $contentPreview = strlen($this->message->content) > 100
            ? substr($this->message->content, 0, 100) . '...'
            : $this->message->content;

        return [
            'type' => 'new_message',
            'message_id' => $this->message->id,
            'sender_id' => $this->message->sender_id,
            'sender_name' => $this->message->sender->userName,
            'content_preview' => $contentPreview,
            'message' => "{$this->message->sender->userName} sent you a message",
            'link' => route('messages.show', $this->message->sender_id),
        ];
    }
}