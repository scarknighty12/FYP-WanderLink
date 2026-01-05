<?php

namespace App\Listeners;

use App\Events\UserJoinedTrip;
use App\Notifications\NewTripJoiner;

class NotifyTripOwner
{
    public function handle(UserJoinedTrip $event): void
    {
        // Notify the trip owner that someone joined
        $event->itinerary->user->notify(new NewTripJoiner(
            $event->itinerary,
            $event->user
        ));
    }
}
