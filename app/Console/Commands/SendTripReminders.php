<?php

namespace App\Console\Commands;

use App\Models\Itinerary;
use App\Notifications\UpcomingTripReminder;
use Illuminate\Console\Command;

class SendTripReminders extends Command
{
    protected $signature = 'notifications:send-trip-reminders';
    protected $description = 'Send reminders for upcoming trips (1 day before departure)';

    public function handle(): int
    {
        // Find trips starting tomorrow
        $targetDate = now()->addDay()->startOfDay();

        $trips = Itinerary::whereDate('departure_date', $targetDate)->get();

        foreach ($trips as $trip) {
            // Notify trip owner
            $trip->user->notify(new UpcomingTripReminder($trip, 1));

            // Notify all joined users
            foreach ($trip->joinedUsers as $user) {
                $user->notify(new UpcomingTripReminder($trip, 1));
            }
        }

        $this->info("Trip reminders sent for {$trips->count()} trip(s) departing tomorrow.");
        return Command::SUCCESS;
    }
}
