<?php

namespace App\Notifications;

use App\Models\Itinerary;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewTripJoiner extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Itinerary $itinerary,
        public readonly User $joiner
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type' => 'new_trip_joiner',
            'itinerary_id' => $this->itinerary->id,
            'trip_name' => $this->itinerary->trip_name,
            'joiner_id' => $this->joiner->id,
            'joiner_name' => $this->joiner->userName,
            'message' => "{$this->joiner->userName} joined your trip \"{$this->itinerary->trip_name}\"",
            'link' => route('my.trips'),
        ];
    }
}
