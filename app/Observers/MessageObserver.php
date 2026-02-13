<?php

namespace App\Observers;

use App\Models\Message;
use App\Notifications\NewMessage;

class MessageObserver
{
    public function created(Message $message): void
    {
        // Notify the receiver when a new message is sent
        $message->receiver->notify(new NewMessage($message));
    }
}
