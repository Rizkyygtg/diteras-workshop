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
                'password' => bcrypt('rahasia'),
                'role' => 'cashier'
            ]
        );
        User::create(
            [
                'name' => 'admin ',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('rahasia'),
                'role' => 'admin'
            ]
        );
        User::create(
            [
                'name' => 'waiter',
                'email' => 'pelayan@gmail.com',
                'password' => bcrypt('rahasia'),
                'role' => 'waiter'
            ]
        );
        User::create(
            [
                'name' => 'chef',
                'email' => 'pemasak@gmail.com',
                'password' => bcrypt('rahasia'),
                'role' => 'chef',
                'fcm_token' => 'test token'
            ]
        );
    }
}
