<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaction;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class GrafikController extends Controller
{
    public function index()
    {


        $product_top  = DetailTransaction::with('menu')
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'selesai');
            })
            ->whereMonth('created_at', now()->month)
            ->get()
            ->groupBy('menu.name')
            ->map(function ($item) {
                return $item->sum('qty');
            })
            ->sortDesc()
            ->take(10);

        $product_top_nominal = DetailTransaction::with('menu')
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'selesai');
            })
            ->whereMonth('created_at', now()->month)
            ->get()
            ->groupBy('menu.name')
            ->map(function ($item) {
                return $item->sum('sub_total');
            })
            ->sortDesc()
            ->take(10);

        $kategori_top = DetailTransaction::with('menu')
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'selesai');
            })
            ->whereMonth('created_at', now()->month)
            ->get()
            ->groupBy('menu.category')
            ->map(function ($item) {
                return $item->sum('qty');
            })
            ->sortDesc();

        // TAMBAHAN: Untuk grafik pertama (Total Transaksi Kotor) dalam RUPIAH
        $kategori_rupiah = DetailTransaction::with('menu')
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'selesai');
            })
            ->whereMonth('created_at', now()->month)
            ->get()
            ->groupBy('menu.category')
            ->map(function ($item) {
                return $item->sum('sub_total');
            })
            ->sortDesc();

        $penjualan = collect(range(1, 12))->mapWithKeys(function ($month) {
            return [$month => 0];
        });

        $transactionData = Transaction::where('status', 'selesai')
            ->selectRaw('MONTH(created_at) as month, SUM(total_price_final) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->mapWithKeys(function ($item) {
                return [date('F', mktime(0, 0, 0, $item->month, 10)) => $item->total];
            });

        $penjualan = $penjualan->mapWithKeys(function ($value, $key) {
            $monthName = date('F', mktime(0, 0, 0, $key, 10));
            return [$monthName => $value];
        })->merge($transactionData);

        return view('financials.grafik.index', [
            'product_top' => $product_top,
            'product_top_nominal' => $product_top_nominal,
            'kategori_top' => $kategori_top,
            'kategori_rupiah' => $kategori_rupiah,
            'penjualan' => $penjualan
        ]);
    }

    public function filterByDate(Request $request)
    {
        $request->validate([
            'from' => 'required',
            'to' => 'required',
        ], [
            'from.required' => 'Tanggal awal harus diisi',
            'to.required' => 'Tanggal akhir harus diisi',
        ]);

        $from = Carbon::parse($request->input('from'));
        $to = Carbon::parse($request->input('to'))->endOfDay();

        $product_top  = DetailTransaction::with('menu')
            ->whereHas('transaction', function ($query) use ($from, $to) {
                $query->where('status', 'selesai')
                    ->whereBetween('created_at', [$from, $to]);
            })
            ->get()
            ->groupBy('menu.name')
            ->map(function ($item) {
                return $item->sum('qty');
            })
            ->sortDesc()
            ->take(10);

        $product_top_nominal = DetailTransaction::with('menu')
            ->whereHas('transaction', function ($query) use ($from, $to) {
                $query->where('status', 'selesai')
                    ->whereBetween('created_at', [$from, $to]);
            })
            // ->whereMonth('created_at', now()->month)
            ->get()
            ->groupBy('menu.name')
            ->map(function ($item) {
                return $item->sum('sub_total');
            })
            ->sortDesc()
            ->take(10);

        $kategori_top = DetailTransaction::with('menu')
            ->whereHas('transaction', function ($query) use ($from, $to) {
                $query->where('status', 'selesai')
                    ->whereBetween('created_at', [$from, $to]);
            })
            ->get()
            ->groupBy('menu.category')
            ->map(function ($item) {
                return $item->sum('qty');
            })
            ->sortDesc();

        // TAMBAHAN: Untuk grafik pertama (Total Transaksi Kotor) dalam RUPIAH
        $kategori_rupiah = DetailTransaction::with('menu')
            ->whereHas('transaction', function ($query) use ($from, $to) {
                $query->where('status', 'selesai')
                    ->whereBetween('created_at', [$from, $to]);
            })
            ->get()
            ->groupBy('menu.category')
            ->map(function ($item) {
                return $item->sum('sub_total');
            })
            ->sortDesc();

        $penjualan = collect(range(1, 12))->mapWithKeys(function ($month) {
            return [$month => 0];
        });

        $transactionData = Transaction::where('status', 'selesai')
            ->selectRaw('MONTH(created_at) as month, SUM(total_price_final) as total')
            ->whereYear('created_at', $from->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->mapWithKeys(function ($item) {
                return [date('F', mktime(0, 0, 0, $item->month, 10)) => $item->total];
            });

        $penjualan = $penjualan->mapWithKeys(function ($value, $key) {
            $monthName = date('F', mktime(0, 0, 0, $key, 10));
            return [$monthName => $value];
        })->merge($transactionData);

        return view('financials.grafik.index', [
            'product_top' => $product_top,
            'product_top_nominal' => $product_top_nominal,
            'kategori_top' => $kategori_top,
            'kategori_rupiah' => $kategori_rupiah,
            'penjualan' => $penjualan,
            'from' => $request->from,
            'to' => $request->to
        ]);
    }
}