<?php

namespace Database\Seeders;

use App\Models\Spending;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SpendingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        for ($i = 0; $i < 10; $i++) {
            # code...
            $i + 1;
            $data = [
                'total' => rand(1000, 10000),
                'description' => 'pengeluaran ' . $i,
                'date' => Carbon::now()
            ];
            Spending::create($data);
        }
    }
}
