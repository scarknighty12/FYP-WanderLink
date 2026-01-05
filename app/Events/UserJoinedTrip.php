<?php

namespace App\Events;

use App\Models\Itinerary;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserJoinedTrip
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly Itinerary $itinerary,
        public readonly User $user
    ) {}
}
