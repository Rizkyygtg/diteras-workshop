<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    //
    public function index()
    {
        $detailTransactions = DetailTransaction::with('transaction', 'Menu')->whereHas('transaction', function($query){
            $query->where('status', 'selesai');
        })->get();

        // return "aaaa";

        return view("financials/reports/index", ['reports' => $detailTransactions]);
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
            ->whereHas('transaction', function($query){
                $query->where('status', 'selesai');
            })
            ->whereDate('created_at', '<=', $to);

        if ($paymentType != 'all') {
            $detailTransactionsQuery->whereHas('transaction', function($query){
                $query->where('status', 'selesai');
            })->whereHas('transaction', function ($query) use ($paymentType) {
                $query->where('payment_type', $paymentType);
            });
        }

        $detailTransactions = $detailTransactionsQuery->get();

        return view("financials/reports/index", ['reports' => $detailTransactions, 'from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d'), 'paymentType' => $paymentType]);

    }
}
