<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('itineraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('trip_name');
            $table->text('trip_description')->nullable();
            $table->date('departure_date');
            $table->date('end_date');
            $table->string('continent', 50);
            $table->json('open_for')->nullable();
            $table->string('travel_style', 50);
            $table->text('rules')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'departure_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itineraries');
    }
};
