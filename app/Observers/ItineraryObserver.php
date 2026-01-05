<?php

namespace App\Observers;

use App\Models\Itinerary;
use App\Notifications\ItineraryUpdated;

class ItineraryObserver
{
    public function updated(Itinerary $itinerary): void
    {
        // Notify all joined users when itinerary is updated
        // Don't notify the owner
        $joinedUsers = $itinerary->joinedUsers()->where('users.id', '!=', $itinerary->user_id)->get();

        foreach ($joinedUsers as $user) {
            $user->notify(new ItineraryUpdated($itinerary, 'details_updated'));
        }
    }

    public function deleted(Itinerary $itinerary): void
    {
        // Notify all joined users when itinerary is deleted
        $joinedUsers = $itinerary->joinedUsers()->where('users.id', '!=', $itinerary->user_id)->get();

        foreach ($joinedUsers as $user) {
            $user->notify(new ItineraryUpdated($itinerary, 'deleted'));
        }
    }
}
