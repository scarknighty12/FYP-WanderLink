<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('userRole', ['User', 'Admin'])->default('User');
            $table->enum('gender', ['Male', 'Female']);
            $table->integer('age');
            $table->varchar('biodata', 255);
            $table->string('profileImg', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['userRole', 'gender']);
        });
    }
};
