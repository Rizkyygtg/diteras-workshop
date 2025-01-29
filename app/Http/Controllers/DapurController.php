<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaction;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DapurController extends Controller
{
    public function index()
    {

        $transactions = Transaction::where('status', 'diproses')
            ->with('detailTransaction.menu')
            ->orderBy('created_at', 'desc')
            ->where('kategori', 'biasa')
            ->get();


        return view('dapur.dapur', [
            'transactions' => $transactions
        ]);
    }
    public function index_penyewaan()
    {
        $transactions = Transaction::where('status', 'diproses')
            ->with('detailTransaction.menu')
            ->orderBy('created_at', 'desc')
            ->where('kategori', 'penyewaan')
            ->get();

        return view('dapur.penyewaan', [
            'transactions' => $transactions
        ]);
    }

    public function detail($transaction)
    {
        $transaction = Transaction::where('id', $transaction)
            ->with('detailTransaction.menu')
            ->first();

        return view('dapur.detail', [
            'transaction' => $transaction
        ]);
    }

    public function prosesMenu(Request $request)
    {
        $detail = DetailTransaction::findOrFail($request->id);
        // return $detail;
        if ($request->has('selesaikan')) {
            $detail->status = 'selesai';
        } else {
            $detail->status = 'dibatalkan';
        }
        $detail->save();

        return redirect()->back();
    }

    public function selesaikanPesanan(Request $request)
    {

        $transaction = Transaction::findOrFail($request->id);

        if ($transaction->tipe_pesanan == 'ditempat') {
            $transaction->status = 'selesai';
        } else {
            $transaction->status = 'dikirim';
        }

        $detail = DetailTransaction::where('transaction_id', $transaction->id)->get();
        foreach ($detail as $key => $value) {
            if ($value->status != 'dibatalkan') {
                DetailTransaction::where('id', $value->id)->update([
                    "status" => "selesai"
                ]);
            }
        }

        $transaction->save();

        return redirect()->route('dapur');
    }
}
