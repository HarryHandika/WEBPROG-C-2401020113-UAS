<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // create manager
        User::factory()->create([
            'name' => 'Manager',
            'email' => 'manager@example.com',
            'role' => 'manager',
            'password' => bcrypt('password'),
        ]);

        // sample member
        User::factory()->create([
            'name' => 'Member',
            'email' => 'member@example.com',
            'role' => 'member',
            'password' => bcrypt('password'),
        ]);

        // Optionally create sample books
        \App\Models\Book::factory()->count(5)->create();
    }
}
