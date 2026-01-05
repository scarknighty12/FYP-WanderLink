<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reviewer_id')->constrained('users')->cascadeOnDelete()->comment('User giving the review');
            $table->foreignId('reviewed_user_id')->constrained('users')->cascadeOnDelete()->comment('User being reviewed');
            $table->foreignId('itinerary_id')->constrained('itineraries')->cascadeOnDelete()->comment('Trip associated with the review');
            $table->integer('rating')->min(1)->max(5)->comment('Rating from 1 to 5');
            $table->text('review')->nullable()->comment('Written review content');
            $table->timestamps();

            $table->unique(['reviewer_id', 'reviewed_user_id', 'itinerary_id'], 'unique_review_per_trip');
            $table->index(['reviewed_user_id', 'rating']);
            $table->index('itinerary_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_reviews');
    }
};
