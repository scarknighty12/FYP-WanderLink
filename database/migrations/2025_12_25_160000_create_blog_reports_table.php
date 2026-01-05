<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete()->comment('User making the report');
            $table->foreignId('blog_post_id')->constrained('blog_posts')->cascadeOnDelete()->comment('Blog post being reported');
            $table->enum('reason', [
                'inappropriate_content',
                'spam',
                'misinformation',
                'harassment',
                'copyright_violation',
                'other'
            ])->default('other');
            $table->text('description')->nullable()->comment('Detailed description of the issue');
            $table->enum('status', ['pending', 'under_review', 'resolved', 'dismissed'])->default('pending');
            $table->text('admin_notes')->nullable()->comment('Notes added by admin during review');
            $table->timestamps();

            $table->index(['blog_post_id', 'status']);
            $table->index('reporter_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_reports');
    }
};
