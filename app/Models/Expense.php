<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'itinerary_id',
        'category',
        'description',
        'amount',
        'currency',
        'exchange_rate',
        'converted_amount_myr',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'exchange_rate' => 'decimal:6',
        'converted_amount_myr' => 'decimal:2',
    ];

    public function itinerary(): BelongsTo
    {
        return $this->belongsTo(Itinerary::class);
    }

    /**
     * Calculate the amount each person should pay for this expense
     */
    public function getPerPersonAmount(): float
    {
        $itinerary = $this->itinerary;
        if (!$itinerary) {
            return 0;
        }

        // Count owner + all joined participants
        $participantCount = $itinerary->joinedUsers()->count() + 1;

        return $this->converted_amount_myr / $participantCount;
    }
}
