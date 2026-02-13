<?php

namespace App\Notifications;

use App\Models\Itinerary;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class ItineraryUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Itinerary $itinerary,
        public readonly string $updateType
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type' => 'itinerary_updated',
            'itinerary_id' => $this->itinerary->id,
            'trip_name' => $this->itinerary->trip_name,
            'organizer_id' => $this->itinerary->user_id,
            'organizer_name' => $this->itinerary->user->userName,
            'update_type' => $this->updateType,
            'message' => "\"{$this->itinerary->trip_name}\" has been updated",
            'link' => route('my.trips'),
        ];
    }
}