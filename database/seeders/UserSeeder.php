<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::create(
            [
                'name' => 'kasir 1',
                'email' => 'kasir@gmail.com',
                'email_verified' => 1,
                'password' => bcrypt('rahasia'),
                'role' => 'cashier'
            ]
        );
        User::create(
            [
                'name' => 'admin ',
                'email' => 'admin@gmail.com',
                'email_verified' => 1,
                'password' => bcrypt('rahasia'),
                'role' => 'admin'
            ]
        );
    }
}
