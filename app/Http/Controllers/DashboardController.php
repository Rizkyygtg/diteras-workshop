<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\Spending;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    //
    public function index()
    {

        $pengaturan = Pengaturan::first();
        $totalPriceToday = Transaction::whereDate('created_at', Carbon::now())->sum('total_price');
        $totalCash = Transaction::whereDate('created_at', Carbon::now())->where('status', 'selesai')->where('kategori', 'biasa')->where('payment_type', 'cash')->sum('total_price');
        $totalQris = Transaction::whereDate('created_at', Carbon::now())->where('status', 'selesai')->where('kategori', 'biasa')->where('payment_type', 'qris')->sum('total_price');
        $totalPrice = Transaction::sum('total_price');
        $totalSpend = Spending::whereDate('date', Carbon::now())->sum('total');
        $totalProfitToday = $totalPriceToday - $totalSpend;
        $allMonths = range(1, 12);

        try {
            $response = Http::get('https://jtinova.com/api/calender');
            $calender = $response->json();

        } catch (\Exception $e) {
            $calender = [];
        }

        // Ambil pendapatan per bulan
        $totalIncomePerMonth = Transaction::selectRaw('COALESCE(SUM(total_price), 0) as total_income, MONTH(created_at) as month')
            ->groupByRaw('MONTH(created_at)')
            ->get();


        // Ubah hasil query menjadi asosiatif dengan kunci sebagai bulan
        $incomeByMonth = $totalIncomePerMonth->pluck('total_income', 'month')->all();

        // Inisialisasi array untuk menyimpan pendapatan per bulan
        $totalIncomePermonthResult = [];

        // Iterasi melalui semua bulan dan tambahkan nilai pendapatan
        $totalIncomePermonthResult = [];

        $totalPeminjamanThisDay = Transaction::with('peminjaman')
            ->where('kategori', 'penyewaan')
            ->whereMonth('created_at', Carbon::now())
            ->where('status', 'selesai')
            ->get();

        $totalPeminjaman = 0;

        foreach ($totalPeminjamanThisDay as $key => $value) {
            $totalPeminjaman += $value->peminjaman->biaya_sewa;
        }


        // Iterasi melalui semua bulan dan tambahkan nilai pendapatan
        foreach ($allMonths as $month) {
            $tempResult = $incomeByMonth[$month] ?? 0;
            array_push($totalIncomePermonthResult, (int) $tempResult);
        }


        $result = array_values($totalIncomePermonthResult);

        // Konversi data ke dalam format yang dapat digunakan oleh Chart.js
        $chartData = [
            'labels' => range(1, 12),
            'datasets' => [
                [
                    'label' => 'Total Income',
                    'data' => $result,
                    'backgroundColor' => 'rgba(75, 192, 192, 0.2)',
                    'borderColor' => 'rgba(75, 192, 192, 1)',
                    'borderWidth' => 1,
                ],
            ],
        ];


        // Mengkonversi array PHP ke dalam format JSON yang dibutuhkan oleh Chart.js
        $chartDataJSON = json_encode($chartData);

        $detail = Transaction::whereMonth('created_at', Carbon::now()->month)->where('status', 'selesai')->get();

        $keuntungan = 0;

        foreach ($detail as $item) {
            $keuntungan += $item->biaya_layanan;
        }

        // $data = [
        //     'total_price_today' => $totalPriceToday,
        //     'totalPrice' => $totalPrice,
        //     'totalProfitToday' => $totalProfitToday,
        //     'totalCash' => $totalCash,
        //     'totalQris' => $totalQris,
        //     'chartDataJson' => $chartDataJSON
        // ];

        // return view("fast-menu.dashboard", $data);
        return view("fast-menu.dashboard", [
            'total_price_today' => $totalPriceToday, 
            'totalPrice' => $totalPrice, 
            'totalProfitToday' => $totalProfitToday, 
            'totalCash' => $totalCash, 
            'totalQris' => $totalQris, 
            'chartDataJson' => $chartDataJSON, 
            'totalSpend' => $totalSpend,  
            'chartKeuntungan' => $keuntungan, 
            'pengaturan' => $pengaturan,
            'total_peminjaman' => $totalPeminjaman,
            'calender' => $calender
        ]);
    }
}
