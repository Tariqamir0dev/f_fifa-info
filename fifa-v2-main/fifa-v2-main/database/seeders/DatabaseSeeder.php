<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Create test user if not exists
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Create admin user with specified credentials
        User::firstOrCreate(
            ['email' => 'tariqhasanamir@gmail.com'],
            [
                'name' => 'Tariq Hasan',
                'password' => \Illuminate\Support\Facades\Hash::make('Aa112233'),
                'email_verified_at' => now(),
            ]
        );
    }
}
