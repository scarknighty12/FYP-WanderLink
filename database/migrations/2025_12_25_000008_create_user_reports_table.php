<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete()->comment('User making the report');
            $table->foreignId('reported_user_id')->constrained('users')->cascadeOnDelete()->comment('User being reported');
            $table->enum('reason', [
                'inappropriate_behavior',
                'fraud_scam',
                'no_show',
                'cancellation_without_notice',
                'rude_disrespectful',
                'safety_concern',
                'other'
            ])->default('other');
            $table->text('description')->nullable()->comment('Detailed description of the incident');
            $table->foreignId('itinerary_id')->nullable()->constrained('itineraries')->cascadeOnDelete()->comment('Related trip if any');
            $table->enum('status', ['pending', 'under_review', 'resolved', 'dismissed'])->default('pending');
            $table->text('admin_notes')->nullable()->comment('Notes added by admin during review');
            $table->timestamps();

            $table->index(['reported_user_id', 'status']);
            $table->index('reporter_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_reports');
    }
};
