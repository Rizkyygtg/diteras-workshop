<?php

namespace Database\Seeders;

use App\Models\Table;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $user = User::where('role', 'waiter')->first();
        $table = Table::first();


        // for ($i = 0; $i < 10; $i++) {
        //     # code...
        //     Transaction::create(
        //         [
        //             'id' => 'TRK123456'.$i,
        //             'total_price' => 12000,
        //             'total_pay' => 0,
        //             'total_return' => 0,
        //             'status' => $i % 2 == 0 ? 'done' : 'wait',
        //             'customer_name' => 'ucup',
        //             'waiter_id' => $user->id,
        //             'table_id' => $table->id,
        //             'payment_type' => 'cash'
        //         ]
        //     );
        // }
        Transaction::create(
            [
                'id' => 'TRK1234567',
                'total_price' => 12000,
                'total_pay' => 0,
                'total_return' => 0,
                'status_pesanan' => "1",
                'status' => 'wait',
                'customer_name' => 'ucup',
                'waiter_id' => $user->id,
                'table_id' => $table->id,
                'payment_type' => 'cash'
            ]
        );
    }
}
