<?php

namespace App\Observers;

use App\Models\BuddyRequest;
use App\Notifications\BuddyRequestReceived;
use App\Notifications\BuddyRequestResponded;

class BuddyRequestObserver
{
    public function created(BuddyRequest $buddyRequest): void
    {
        // Notify the receiver when a new buddy request is sent
        $buddyRequest->receiver->notify(new BuddyRequestReceived($buddyRequest));
    }

    public function updated(BuddyRequest $buddyRequest): void
    {
        // Only notify if status changed from pending
        if ($buddyRequest->wasChanged('status') && $buddyRequest->status !== 'pending') {
            // Get the original status to check if it was pending
            $originalStatus = $buddyRequest->getOriginal('status');

            if ($originalStatus === 'pending') {
                $buddyRequest->sender->notify(new BuddyRequestResponded(
                    $buddyRequest,
                    $buddyRequest->status
                ));
            }
        }
    }
}
