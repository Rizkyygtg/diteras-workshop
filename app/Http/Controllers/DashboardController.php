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

        $totalPriceToday = Transaction::whereDate('created_at', Carbon::now())->where('status', 'selesai')->sum('total_price') + Transaction::whereDate('created_at', Carbon::now())->where('status', 'selesai')->sum('biaya_layanan') + Transaction::whereDate('created_at', Carbon::now())->where('status', 'selesai')->sum('biaya_kurir') + Transaction::whereDate('created_at', Carbon::now())->where('status', 'selesai')->sum('biaya_takeaway');

        $totalCash = Transaction::whereDate('created_at', Carbon::now())->where('status', 'selesai')->where('payment_type', 'cash')->sum('total_price') + Transaction::whereDate('created_at', Carbon::now())->where('status', 'selesai')->where('payment_type', 'cash')->sum('biaya_layanan') + Transaction::whereDate('created_at', Carbon::now())->where('status', 'selesai')->where('payment_type', 'cash')->sum('biaya_kurir') + Transaction::whereDate('created_at', Carbon::now())->where('status', 'selesai')->where('payment_type', 'cash')->sum('biaya_takeaway');
        $totalQris = Transaction::whereDate('created_at', Carbon::now())->where('status', 'selesai')->where('payment_type', 'qris')->sum('total_price') + Transaction::whereDate('created_at', Carbon::now())->where('status', 'selesai')->where('payment_type', 'qris')->sum('biaya_layanan') + Transaction::whereDate('created_at', Carbon::now())->where('status', 'selesai')->where('payment_type', 'qris')->sum('biaya_kurir') + Transaction::whereDate('created_at', Carbon::now())->where('status', 'selesai')->where('payment_type', 'qris')->sum('biaya_takeaway');

        $totalPrice = Transaction::where('status', 'selesai')->sum('total_price') + Transaction::where('status', 'selesai')->sum('biaya_layanan') + Transaction::where('status', 'selesai')->sum('biaya_kurir') + Transaction::where('status', 'selesai')->sum('biaya_takeaway');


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
        $totalIncomePerMonth = Transaction::selectRaw('COALESCE(SUM(total_price + biaya_layanan + biaya_kurir + biaya_takeaway), 0) as total_income, MONTH(created_at) as month')
            ->where('status', 'selesai')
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
            ->whereDate('created_at', Carbon::now())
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

        $keuntunganPerBulan = [];

        foreach ($allMonths as $month) {
            $detailKeuntunganPerBulan = Transaction::with(['peminjaman'])
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', Carbon::now()->year)
                ->where('status', 'selesai')
                ->get();

            $keuntunganTefa = 0;
            $keuntunganTeras = 0;

            foreach ($detailKeuntunganPerBulan as $item) {
                if ($item->peminjaman) {
                    $keuntunganTefa += (($item->peminjaman->biaya_sewa / 2) + ($item->biaya_layanan / 2));
                    $keuntunganTeras += (($item->peminjaman->biaya_sewa / 2) + ($item->biaya_layanan / 2));
                } else {
                    $keuntunganTeras += ($item->biaya_layanan / 2);
                    $keuntunganTefa += ($item->biaya_layanan / 2);
                }
            }

            $keuntunganPerBulan[] = [
                'bulan' => Carbon::create()->month($month)->locale('id')->translatedFormat('F'),
                'keuntungan_tefa' => $keuntunganTefa,
                'keuntungan_teras' => $keuntunganTeras,
            ];
        }


        // Mengkonversi array PHP ke dalam format JSON yang dibutuhkan oleh Chart.js
        $chartDataJSON = json_encode($chartData);

        $keuntunganTefaBulanIni = 0;
        $keuntunganTerasBulanIni = 0;
        $detailKeuntunganBulanIni = Transaction::with(['peminjaman'])->whereMonth('created_at', Carbon::now()->month)->where('status', 'selesai')->get();

        foreach ($detailKeuntunganBulanIni as $item) {
            if ($item->peminjaman) {
                $keuntunganTefaBulanIni += (($item->peminjaman->biaya_sewa / 2) + ($item->biaya_layanan / 2));
                $keuntunganTerasBulanIni += (($item->peminjaman->biaya_sewa / 2) + ($item->biaya_layanan / 2));
            } else {
                $keuntunganTerasBulanIni += ($item->biaya_layanan / 2);
                $keuntunganTefaBulanIni += ($item->biaya_layanan / 2);
            }
        }

        $detail = Transaction::whereMonth('created_at', Carbon::now()->month)->where('status', 'selesai')->get();

        $keuntungan = 0;

        foreach ($detail as $item) {
            $keuntungan += $item->biaya_layanan;
        }

        $keuntunganTefaQris = 0;
        $keuntunganTerasQris = 0;
        $detailKeuntunganHariIniQris = Transaction::with(['peminjaman'])->where('payment_type', 'qris')->whereDate('created_at', Carbon::now())->where('status', 'selesai')->get();

        foreach ($detailKeuntunganHariIniQris as $item) {
            if ($item->peminjaman) {
                $keuntunganTefaQris += (($item->peminjaman->biaya_sewa / 2) + ($item->biaya_layanan / 2));
                $keuntunganTerasQris += (($item->peminjaman->biaya_sewa / 2) + ($item->biaya_layanan / 2));
            } else {
                $keuntunganTerasQris += ($item->biaya_layanan / 2);
                $keuntunganTefaQris += ($item->biaya_layanan / 2);
            }
        }

        $keuntunganTefaCash = 0;
        $keuntunganTerasCash = 0;
        $detailKeuntunganHariIniCash = Transaction::with(['peminjaman'])->where('payment_type', 'cash')->whereDate('created_at', Carbon::now())->where('status', 'selesai')->get();

        foreach ($detailKeuntunganHariIniCash as $item) {
            if ($item->peminjaman) {
                $keuntunganTefaCash += (($item->peminjaman->biaya_sewa / 2) + ($item->biaya_layanan / 2));
                $keuntunganTerasCash += (($item->peminjaman->biaya_sewa / 2) + ($item->biaya_layanan / 2));
            } else {
                $keuntunganTerasCash += ($item->biaya_layanan / 2);
                $keuntunganTefaCash += ($item->biaya_layanan / 2);
            }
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
            'calender' => $calender,
            'keuntungan_tefa_today_cash' => $keuntunganTefaCash,
            'keuntungan_teras_today_cash' => $keuntunganTerasCash,
            'keuntungan_tefa_today_qris' => $keuntunganTefaQris,
            'keuntungan_teras_today_qris' => $keuntunganTerasQris,
            'keuntungan_tefa_monthly' => $keuntunganTefaBulanIni,
            'keuntungan_teras_monthly' => $keuntunganTerasBulanIni,
            'keuntungan_per_bulan' => $keuntunganPerBulan

        ]);
    }
}
