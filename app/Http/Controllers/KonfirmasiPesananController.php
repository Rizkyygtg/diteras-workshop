<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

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

        $transaction = Transaction::with(['customer'])->find($request->id_transaction);


        if ($transaction->tipe_pesanan == 'ditempat') {

            $total_bayar = (int) str_replace(',', '', $request->total_bayar);

            $transaction->total_pay = $total_bayar;
            $transaction->total_return = $total_bayar - $transaction->total_price;
            $transaction->nomeja = $request->no_meja;
        }


        try {

            $firebase = app('firebase.messaging');
            $message = CloudMessage::withTarget('token', $transaction->customer->fcm_token)
                ->withNotification(Notification::create("Transaksi", "Pesanan anda sedang diproses"));

            $firebase->send($message);
        } catch (\Throwable $th) {
            //throw $th;
        }

        $transaction->status = 'diproses';
        $transaction->save();

        return redirect()->back()->with('success', 'Pesanan berhasil diproses');
    }
}
