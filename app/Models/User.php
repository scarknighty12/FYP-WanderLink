<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'userName',
        'userEmail',
        'userContact',
        'password',
        'userRole',
        'gender',
        'age',
        'biodata',
        'profileImg',
        'travelPreference'
    ];

    /**
     * Get the name of the unique identifier for the user.
     *
     * @return string
     */
    public function getAuthIdentifierName()
    {
        return 'id';
    }

    /**
     * Get the column name for the "remember me" token.
     *
     * @return string
     */
    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(Itinerary::class);
    }

    public function joinedTrips(): BelongsToMany
    {
        return $this->belongsToMany(Itinerary::class, 'user_itinerary', 'user_id', 'itinerary_id')
            ->withTimestamps();
    }

    public function givenReviews(): HasMany
    {
        return $this->hasMany(UserReview::class, 'reviewer_id');
    }

    public function receivedReviews(): HasMany
    {
        return $this->hasMany(UserReview::class, 'reviewed_user_id');
    }

    public function scopeWithReviewsCount($query)
    {
        return $query->withCount('receivedReviews as reviews_count');
    }

    public function averageRating()
    {
        return $this->receivedReviews()->avg('rating') ?? 0;
    }

    public function reportsMade(): HasMany
    {
        return $this->hasMany(UserReport::class, 'reporter_id');
    }

    public function reportsReceived(): HasMany
    {
        return $this->hasMany(UserReport::class, 'reported_user_id');
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function emergencyContacts(): HasMany
    {
        return $this->hasMany(EmergencyContact::class);
    }

    public function lastMessageWith($userId)
    {
        return Message::between($this->id, $userId)
            ->latest()
            ->first();
    }

    public function buddyRequestsSent(): HasMany
    {
        return $this->hasMany(BuddyRequest::class, 'sender_id');
    }

    public function buddyRequestsReceived(): HasMany
    {
        return $this->hasMany(BuddyRequest::class, 'receiver_id');
    }

    public function friends()
    {
        $sent = $this->buddyRequestsSent()->where('status', 'approved')->pluck('receiver_id');
        $received = $this->buddyRequestsReceived()->where('status', 'approved')->pluck('sender_id');
        
        return User::whereIn('id', $sent->concat($received))->get();
    }
}
