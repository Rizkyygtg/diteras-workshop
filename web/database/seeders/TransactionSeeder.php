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


        $data = [
            [
                'id' => 'TRK1234567',
                'total_price' => 12000,
                'total_pay' => 0,
                'total_return' => 0,
                'status' => 'wait',
                'customer_name' => 'ucup',
                'waiter_id' => $user->id,
                'table_id' => $table->id,
                'payment_type' => 'cash'
            ],
            [
                'id' => 'TRK1234568',
                'total_price' => 12000,
                'total_pay' => 0,
                'total_return' => 0,
                'status' => 'done',
                'customer_name' => 'ucup',
                'waiter_id' => $user->id,
                'table_id' => $table->id,
                'payment_type' => 'qris'
            ]
        ];
        foreach ($data as $key => $value) {
            # code...
            Transaction::create($value);
        }
    }
}
