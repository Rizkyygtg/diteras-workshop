<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::create([
            'name' => 'Customer',
            'email' => 'customer@gmail.com',
            'password' => bcrypt('rahasia'),
            'role' => 'customer',
            'nohp' => '081234567890',
        ]);

        $this->call([
            UserSeeder::class,
            // MenuSeeder::class,
            // TransactionSeeder::class,
            // DetailTransactionSeeder::class
        ]);

        
    }
}
