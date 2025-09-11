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
        User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin Khan',
            'email' => 'admin@email.com',
            'password' => 'Laravel@12345',
            'role' => 'admin'
        ]);

        User::factory()->create([
            'name' => 'Creator Khan Zero',
            'email' => 'creator@email.com',
            'password' => "Laravel@12345",
            'role' => 'creator'
        ]);

        User::factory()->create([
            'name' => 'Creator Khan One',
            'email' => 'creator1@email.com',
            'password' => "Laravel@12345",
            'role' => 'creator'
        ]);

        $this->call([
            CategorySeeder::class,
            PostSeeder::class
        ]);
    }
}
