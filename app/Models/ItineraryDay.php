<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ItineraryDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'itinerary_id',
        'day_number',
        'destination',
        'notes',
    ];

    public function itinerary()
    {
        return $this->belongsTo(Itinerary::class);
    }

    public function scopePopularDestinations($query, $limit = 10)
    {
        return $query->select('destination', DB::raw('COUNT(*) as occurrence_count'))
            ->groupBy('destination')
            ->orderByDesc('occurrence_count')
            ->limit($limit);
    }
}
