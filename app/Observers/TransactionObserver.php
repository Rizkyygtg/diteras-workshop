<?php
namespace App\Observers;

use App\Models\Transaction;
use Carbon\Carbon;

class TransactionObserver
{
    public function creating(Transaction $transaction)
    {

    $date = $transaction->created_at
                    ? Carbon::parse($transaction->created_at)->startOfDay()
                    : Carbon::today();

        $lastNumber = Transaction::whereDate('created_at', $date)
                        ->max('daily_number');

        $transaction->daily_number = $lastNumber ? $lastNumber + 1 : 1;
    }
}