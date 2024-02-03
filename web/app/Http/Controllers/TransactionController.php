<?php

namespace App\Http\Controllers;

use App\Exceptions\WebException;
use App\Models\DetailTransaction;
use App\Models\Transaction;
use App\Models\User;
use App\Utils\Helper;
use Illuminate\Http\Request;
use Kreait\Firebase\Messaging\Notification;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $transactions = Transaction::all();
        return view('financials.transaction.index', ['transactions' => $transactions]);
    }

    public function kasir()
    {
        $detailTransactions = DetailTransaction::where('status', '<>', 'served')->with('transaction', 'menu', 'transaction.table')->get();
        return view('fast-menu.kasir', ['detailTransactions' => $detailTransactions]);
    }



    public function printRecipt($transactionId)
    {
        $transaction = Transaction::where('id', $transactionId)->with('detailTransaction', 'detailTransaction.menu', 'table', 'waiter')->first();
        if (!isset($transaction)) {
            throw new WebException('Transaction with' . $transactionId . " Not found");
        }
        return view('receipt', ['transaction' => $transaction]);
    }

    public function remind(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);
        $users = User::where('role', 'chef')->get();
        foreach ($users as $key => $value) {
            # code...
            // haii tolong selesaikan pesanan ini / silahkan cepat disajikan
            Helper::sendNotif($value->fcm_token, Notification::create('Ada Pesanan', 'Hai tolong segera selesaikan pesanan'), [
                'data' => $request->input('id')
            ]);
        }
        return back()->with('success', 'berhasil mengirim notifikasi');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $transaction = Transaction::where('id', $id)->with('detailTransaction', 'detailTransaction.menu')->first();
        return view('financials.transaction.detail', ['transaction' => $transaction]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
