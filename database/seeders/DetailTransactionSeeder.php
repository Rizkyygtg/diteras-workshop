<?php

namespace Database\Seeders;

use App\Models\DetailTransaction;
use App\Models\Menu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DetailTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $menu = Menu::get();

        // for ($i = 0; $i < 10; $i++) {
        //     # code...
        //     $data = [
        //         'transaction_id' => 'TRK123456'.$i,
        //         'menu_id' => $menu->id,
        //         'status' => $i % 2 == 0 ? 'waiting_for_cooking' : 'served',
        //         'qty' => 1,
        //         'sub_total' => $menu->price * 1
        //     ];
        //     DetailTransaction::create(
        //         $data
        //     );
        // }l
        
        $data = [
            'transaction_id' => 'TRK1234567',
            'menu_id' => $menu[0]->id,
            'status' => 'served',
            'qty' => 1,
            'sub_total' => $menu[0]->price * 1
        ];
        DetailTransaction::create(
            $data
        );
        $data = [
            'transaction_id' => 'TRK1234567',
            'menu_id' => $menu[1]->id,
            'status' => 'served',
            'qty' => 1,
            'sub_total' => $menu[1]->price * 1
        ];
        DetailTransaction::create(
            $data
        );
    }
}
