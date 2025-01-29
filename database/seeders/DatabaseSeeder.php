<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Gedung;
use App\Models\Menu;
use App\Models\Pengaturan;
use App\Models\User;
use App\Models\VersionMobile;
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

        Pengaturan::create([
            'biaya_layanan' => 1000,
            'keuntungan_diteras' => 7,
            'keuntungan_jtinova' => 3,
            'biaya_kurir_1' => 2000,
            'biaya_kurir_3' => 3000,
            'biaya_kurir_5' => 5000,
            'biaya_kurir_10' => 10000,
        ]);

        User::create([
            'name' => 'Customer',
            'email' => 'customer@gmail.com',
            'email_verified' => 1,
            'password' => bcrypt('rahasia'),
            'role' => 'customer',
            'nohp' => '081234567890',
        ]);
        User::create([
            'name' => 'Kurir',
            'email' => 'kurir@gmail.com',
            'email_verified' => 1,
            'password' => bcrypt('rahasia'),
            'role' => 'kurir',
            'nohp' => '081234567890',
        ]);

        Menu::create([
            'name' => 'Ayam Goreng',
            'harga_jual' => 15000,
            // 'harga_beli' => 15000,
            'picture' => '67863a6a38ead.png',
            'category' => 'rice',
            'status' => 'available',

        ]);

        VersionMobile::create([
            'version_number' => '1',
            'keterangan' => 'Initial Release',
        ]);

        $gedung = ['Gedung TI', 'Gedung Kesehatan'];

        foreach ($gedung as $item) {
            Gedung::create([
                'name' => $item,
            ]);
        }

        $this->call([
            UserSeeder::class,
            // MenuSeeder::class,
            // TransactionSeeder::class,
            // DetailTransactionSeeder::class
        ]);
    }
}
