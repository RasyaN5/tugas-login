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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Seller',
            'email' => 'admin@gmail.com',
            'password' => 'admin123',
            'role' => 'seller',
        ]);
        User::factory()->create([
            'name' => 'Buyer',
            'email' => 'buyer@gmail.com',
            'password' => 'buyer123',
            'role' => 'buyer',
        ]);
    }
}
