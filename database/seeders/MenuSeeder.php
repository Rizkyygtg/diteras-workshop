<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $menus = [
            [
                'name' => 'nasi goreng Pedas menggunakan udang tambahan',
                'status' => 'available',
                'price' => 12000,
                'category' => 'food',
                'picture' => 'nasi_goreng.jpeg',
            ],
            [
                'name' => 'teh',
                'status' => 'not_available',
                'price' => 3000,
                'category' => 'drink',
                'picture' => 'esteh.png',
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
