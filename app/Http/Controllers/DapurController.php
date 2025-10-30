<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaction;
use App\Models\DiscountTransaction;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class DapurController extends Controller
{
    public function index()
    {

        $transactions = Transaction::where('status', 'diproses')
            ->with(['gedung'])
            ->orderBy('created_at', 'desc')
            ->where('kategori', 'biasa')
            ->where('bayar_nanti', 'ya')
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
            ->with([
                'detailTransaction' => function ($query) use ($transaction) {
                    $query->with('menu')->where('transaction_id', $transaction);
                }
            ])
            ->first();

        return view('dapur.detail', [
            'transaction' => $transaction
        ]);
    }

    public function prosesMenu(Request $request)
    {
        $detail = DetailTransaction::with(['detailCatatanMenu'])->findOrFail($request->id);
        $transaction = Transaction::findOrFail($detail->transaction_id);


        if ($request->has('cancel')) {


            $detail->delete();

            $transaction->total_price = $transaction->total_price - $detail->sub_total;
            $bungkus = 0;

            foreach ($detail->detailCatatanMenu as $key => $value) {
                $bungkus += $value->jumlah * 1000;
            }

            $transaction->biaya_takeaway = $transaction->biaya_takeaway - $bungkus;
            $transaction->total_price_final = $transaction->total_price + $transaction->biaya_layanan + $transaction->biaya_takeaway + $transaction->biaya_kurir;

            $transaction->save();
        } else {

            $detail->status = 'selesai';
            $detail->save();
        }


        return redirect()->back();
    }

    public function selesaikanPesanan(Request $request)
    {

        $transaction = Transaction::with(['customer', 'kurir'])->findOrFail($request->id);

        if ($transaction->tipe_pesanan == 'ditempat') {
            $transaction->status = 'selesai';
        } else {
            $transaction->status = 'dikirim';

            try {
                $firebase = app('firebase.messaging');
                $message = CloudMessage::withTarget('token', $transaction->customer->fcm_token)
                    ->withNotification(Notification::create("Transaksi", "Pesanan anda sedang dikirim"));

                $firebase->send($message);
            } catch (\Throwable $th) {
                //throw $th;
            }

            try {
                $firebase = app('firebase.messaging');
                $message = CloudMessage::withTarget('token', $transaction->kurir->fcm_token)
                    ->withNotification(Notification::create("Transaksi", "Ada pesanan yang harus diantar"));

                $firebase->send($message);
            } catch (\Throwable $th) {
                //throw $th;
            }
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

    public function destroy(Request $request)
{
    try {
        $transaction = Transaction::with(['detailTransaction'])->findOrFail($request->id);
        
        // Delete detail transactions first
        DetailTransaction::where('transaction_id', $transaction->id)->delete();
        
        // Delete discount transaction if exists
        DiscountTransaction::where('transaction_id', $transaction->id)->delete();
        
        // Delete the transaction
        $transaction->delete();
        
        return redirect()->back()->with('success', 'Transaksi berhasil dihapus');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
    }
}

    public function selesaikanPesananBelumBayar(Request $request)
    {
        $transaction = Transaction::with(['customer', 'kurir', 'discount_transaction'])->findOrFail($request->id);

        if ($transaction->tipe_pesanan == 'ditempat') {
            $total_bayar = (int) str_replace(',', '', $request->total_bayar);
            $nominal_diskon = (int) str_replace(',', '', $request->nominal_diskon);

            $newPrice = $transaction->total_price + $transaction->biaya_layanan + $transaction->biaya_takeaway + $transaction->biaya_kurir;

            if ($request->tipe_diskon == 'nominal') {
                $newPrice = $newPrice - $nominal_diskon;
            } else {
                $newPrice = $newPrice - ($newPrice * ($nominal_diskon / 100));
            }

            if ($transaction->discount_transaction) {
                DiscountTransaction::where('transaction_id', $transaction->id)->update([
                    'amount' => $nominal_diskon,
                    'type' => $request->tipe_diskon == 'nominal' ? 'nominal' : 'percent'
                ]);
            } else {
                if ($nominal_diskon != 0) {
                    DiscountTransaction::create([
                        'transaction_id' => $transaction->id,
                        'amount' => $nominal_diskon,
                        'type' => $request->tipe_diskon == 'nominal' ? 'nominal' : 'percent'
                    ]);
                }
            }

            $transaction->total_price_final = $newPrice;

            $transaction->total_pay = $total_bayar;
            $transaction->total_return = $total_bayar - $newPrice;
            $transaction->payment_type = $request->input('payment_type');

            $transaction->status = 'selesai';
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
