<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'userName' => 'Admin',
            'userEmail' => 'admin@wanderlink.com',
            'userContact' => '1234567890',
            'password' => Hash::make('pass1234'),
            'userRole' => 'Admin',
            'gender' => 'Male',
            'age' => 25,
            'biodata' => 'System Administrator',
            'profileImg' => null,
            'travelPreference' => 'Adventure',
        ]);

        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
