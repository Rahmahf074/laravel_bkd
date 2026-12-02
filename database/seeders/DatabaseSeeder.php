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

        User::factory(1)->create([
            'name' => 'admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'email_verified_at' => now(),
            'password' => bcrypt('admin123'), 
        ]);

        User::factory(2)->create([
            'name' => 'rahma',
            'email' => 'rahma@example.com',
            'role' => 'user',
            'email_verified_at' => now(),
            'password' => bcrypt('rahma123'), 
        ]);
        User::factory(3)->create([
            'name' => 'anis',
            'email' => 'anis@example.com',
            'role' => 'user',
            'email_verified_at' => now(),
            'password' => bcrypt('anis23'), 
        ]);
        User::factory(4)->create([
            'name' => 'lita',
            'email' => 'lita@example.com',
            'role' => 'user',
            'email_verified_at' => now(),
            'password' => bcrypt('lita123'), 
        ]);
        User::factory(5)->create([
            'name' => 'fathiyya',
            'email' => 'fath@example.com',
            'role' => 'user',
            'email_verified_at' => now(),
            'password' => bcrypt('fath123'), 
        ]);
        User::factory(6)->create([
            'name' => 'fitri',
            'email' => 'fitri@example.com',
            'role' => 'fitri',
            'email_verified_at' => now(),
            'password' => bcrypt('fitri123'), 
        ]);
    }
}
