<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class KonfirmasiPesananController extends Controller
{
    public function index()
    {

        $transactions = Transaction::where('status', 'menunggu')
            ->with('detailTransaction.menu')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('konfirmasi-pesanan.index', [
            'transactions' => $transactions
        ]);
    }
}
