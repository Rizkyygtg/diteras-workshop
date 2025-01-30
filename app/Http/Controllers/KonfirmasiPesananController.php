<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class KonfirmasiPesananController extends Controller
{
    public function index()
    {

        $transactions = Transaction::with(['customer', 'gedung'])->where('status', 'menunggu')
            ->with('detailTransaction.menu')
            ->orderBy('created_at', 'desc')
            ->get();

            // return $transactions;

        return view('konfirmasi-pesanan.index', [
            'transactions' => $transactions
        ]);
    }

    public function proses(Request $request)
    {

        // return $request->all();

        $transaction = Transaction::find($request->id_transaction);


        if ($transaction->tipe_pesanan == 'ditempat') {

            $total_bayar = (int) str_replace(',', '', $request->total_bayar);

            $transaction->total_pay = $total_bayar;
            $transaction->total_return = $total_bayar - $transaction->total_price;
            $transaction->nomeja = $request->no_meja;

        }

        $transaction->status = 'diproses';
        $transaction->save();

        return redirect()->back()->with('success', 'Pesanan berhasil diproses');
    }
}
