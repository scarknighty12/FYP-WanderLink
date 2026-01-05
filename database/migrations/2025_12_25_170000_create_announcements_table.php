<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title')->comment('Announcement title');
            $table->text('content')->comment('Announcement content');
            $table->string('type')->default('info')->comment('Type: info, warning, success, update');
            $table->boolean('is_active')->default(true)->comment('Whether the announcement is currently active');
            $table->timestamp('published_at')->nullable()->comment('When the announcement was published');
            $table->timestamp('expires_at')->nullable()->comment('When the announcement should expire');
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete()->comment('Admin who created the announcement');
            $table->timestamps();

            $table->index('is_active');
            $table->index('published_at');
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
