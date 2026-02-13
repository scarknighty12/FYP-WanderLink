<?php

namespace App\Notifications;

use App\Models\Itinerary;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class UpcomingTripReminder extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Itinerary $itinerary,
        public readonly int $daysUntil
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type' => 'upcoming_trip_reminder',
            'itinerary_id' => $this->itinerary->id,
            'trip_name' => $this->itinerary->trip_name,
            'departure_date' => $this->itinerary->departure_date->format('Y-m-d'),
            'days_until' => $this->daysUntil,
            'message' => "\"{$this->itinerary->trip_name}\" is in {$this->daysUntil} day" . ($this->daysUntil > 1 ? 's' : '') . "!",
            'link' => route('my.trips'),
        ];
    }
}