<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaction;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    //
    public function index()
    {

        $totalTransaksi = Transaction::where('status', 'selesai')
            ->whereDate('created_at', Carbon::now())
            ->select(DB::raw('SUM(total_price + biaya_layanan + biaya_kurir + biaya_takeaway) as total'))
            ->value('total');

        
        $totalTransaksiByQris = Transaction::where('status', 'selesai')
            ->whereDate('created_at', Carbon::now())
            ->where('payment_type', 'qris')
            ->select(DB::raw('SUM(total_price + biaya_layanan + biaya_kurir + biaya_takeaway) as total'))
            ->value('total');
        
        $totalTransaksiByCash = Transaction::where('status', 'selesai')
        ->whereDate('created_at', Carbon::now())
        ->where('payment_type', 'cash')
        ->select(DB::raw('SUM(total_price + biaya_layanan + biaya_kurir + biaya_takeaway) as total'))
        ->value('total');


        // return array(
        //     'totalTransaksi' => $totalTransaksi,
        //     'totalTransaksiByQris' => $totalTransaksiByQris,
        //     'totalTransaksiByCash' => $totalTransaksiByCash
        // );

        return view("financials/reports/index", []);
    }

    public function filterByDate(Request $request)
    {
        $request->validate([
            'from' => 'required',
            'to' => 'required',
            'payment_type'
        ], []);

        $from = Carbon::parse($request->input('from'));
        $to = Carbon::parse($request->input('to'))->addSeconds(10);
        $paymentType = $request->input('payment_type');

        $detailTransactionsQuery = DetailTransaction::with('transaction', 'Menu')
            ->whereDate('created_at', '>=', $from)
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'selesai');
            })
            ->whereDate('created_at', '<=', $to);

        if ($paymentType != 'all') {
            $detailTransactionsQuery->whereHas('transaction', function ($query) {
                $query->where('status', 'selesai');
            })->whereHas('transaction', function ($query) use ($paymentType) {
                $query->where('payment_type', $paymentType);
            });
        }

        $detailTransactions = $detailTransactionsQuery->get();

        return view("financials/reports/index", ['reports' => $detailTransactions, 'from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d'), 'paymentType' => $paymentType]);
    }
}
