<?php

namespace App\Providers;

use App\Listeners\NotifyTripOwner;
use App\Events\UserJoinedTrip;
use App\Observers\BuddyRequestObserver;
use App\Observers\ItineraryObserver;
use App\Observers\MessageObserver;
use App\Models\BuddyRequest;
use App\Models\Itinerary;
use App\Models\Message;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        UserJoinedTrip::class => [
            NotifyTripOwner::class,
        ],
    ];

    public function boot(): void
    {
        // Register observers
        BuddyRequest::observe(BuddyRequestObserver::class);
        Itinerary::observe(ItineraryObserver::class);
        Message::observe(MessageObserver::class);
    }
}
