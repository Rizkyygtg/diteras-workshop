<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\Spending;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today(); // sesuai timezone app
        $year  = $today->year;

        $pengaturan = Pengaturan::first();

        // ===== Agregasi dasar harian & total =====
        $aggregates = Transaction::selectRaw("
            SUM(CASE WHEN DATE(created_at) = ? AND status = 'selesai' THEN total_price_final ELSE 0 END)         AS total_price_today,
            SUM(CASE WHEN status = 'selesai' THEN total_price_final ELSE 0 END)                                   AS total_price_all,
            SUM(CASE WHEN DATE(created_at) = ? AND status = 'selesai' AND payment_type = 'cash' THEN total_price_final ELSE 0 END) AS total_cash_today,
            SUM(CASE WHEN DATE(created_at) = ? AND status = 'selesai' AND payment_type = 'qris' THEN total_price_final ELSE 0 END) AS total_qris_today
        ", [$today->toDateString(), $today->toDateString(), $today->toDateString()])
            ->first();

        $totalPriceToday = (int) ($aggregates->total_price_today ?? 0);
        $totalPrice      = (int) ($aggregates->total_price_all ?? 0);
        $totalCash       = (int) ($aggregates->total_cash_today ?? 0);
        $totalQris       = (int) ($aggregates->total_qris_today ?? 0);

        $totalSpend = (int) Spending::whereDate('date', $today)->sum('total');
        $totalProfitToday = $totalPriceToday - $totalSpend;

        $allMonths = range(1, 12);
        $calender  = [];

        // ===== Pendapatan per bulan (sesuai logika awal: TIDAK dibatasi tahun) =====
        $totalIncomePerMonth = Transaction::selectRaw('COALESCE(SUM(total_price_final), 0) AS total_income, MONTH(created_at) AS month')
            ->where('status', 'selesai')
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total_income', 'month');

        $result = array_map(fn($m) => (int) ($totalIncomePerMonth[$m] ?? 0), $allMonths);

        $chartData = [
            'labels'   => $allMonths,
            'datasets' => [[
                'label'           => 'Total Income',
                'data'            => $result,
                'backgroundColor' => 'rgba(75, 192, 192, 0.2)',
                'borderColor'     => 'rgba(75, 192, 192, 1)',
                'borderWidth'     => 1,
            ]],
        ];
        $chartDataJSON = json_encode($chartData);

        // ===== Total peminjaman (biaya_sewa) hari ini (kategori=penyewaan, selesai, hari ini) =====
        // Asumsi relasi: peminjaman.transaction_id = transactions.id
        $totalPeminjaman = (int) Transaction::leftJoin('peminjaman_ruangan', 'peminjaman_ruangan.transaction_id', '=', 'transactions.id')
            ->where('transactions.kategori', 'penyewaan')
            ->whereDate('transactions.created_at', $today)
            ->where('transactions.status', 'selesai')
            ->sum('peminjaman_ruangan.biaya_sewa');

        // ===== Keuntungan per bulan (tahun berjalan) =====
        // Logika asli: keuntungan_tefa & _teras identik (biaya_sewa + biaya_layanan ketika ada peminjaman_ruangan, kalau tidak hanya biaya_layanan)
        $keuntunganPerBulan = [];
        foreach ($allMonths as $month) {
            $sum = Transaction::leftJoin('peminjaman_ruangan', 'peminjaman_ruangan.transaction_id', '=', 'transactions.id')
                ->whereMonth('transactions.created_at', $month)
                ->whereYear('transactions.created_at', $year)
                ->where('transactions.status', 'selesai')
                ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN peminjaman_ruangan.transaction_id IS NOT NULL
                            THEN COALESCE(peminjaman_ruangan.biaya_sewa,0) + COALESCE(transactions.biaya_layanan,0)
                        ELSE COALESCE(transactions.biaya_layanan,0)
                    END
                ), 0) AS total_keuntungan
            ")
                ->value('total_keuntungan');

            $bulanName = Carbon::create()->month($month)->locale('id')->translatedFormat('F');
            $keuntunganPerBulan[] = [
                'bulan'            => $bulanName,
                'keuntungan_tefa'  => (int) $sum,
                'keuntungan_teras' => (int) $sum,
            ];
        }

        // ===== Keuntungan bulan ini (tahun berjalan, bulan = now) =====
        $sumMonthly = (int) Transaction::leftJoin('peminjaman_ruangan', 'peminjaman_ruangan.transaction_id', '=', 'transactions.id')
            ->whereMonth('transactions.created_at', $today->month)
            ->whereYear('transactions.created_at', $year)
            ->where('transactions.status', 'selesai')
            ->selectRaw("
            COALESCE(SUM(
                CASE
                    WHEN peminjaman_ruangan.transaction_id IS NOT NULL
                        THEN COALESCE(peminjaman_ruangan.biaya_sewa,0) + COALESCE(transactions.biaya_layanan,0)
                    ELSE COALESCE(transactions.biaya_layanan,0)
                END
            ), 0) AS total_keuntungan
        ")
            ->value('total_keuntungan');

        $keuntunganTefaBulanIni  = $sumMonthly;
        $keuntunganTerasBulanIni = $sumMonthly;

        // ===== Keuntungan bulan ini (hanya biaya_layanan) =====
        $keuntungan = (int) Transaction::whereMonth('created_at', $today->month)
            ->where('status', 'selesai')
            ->sum('biaya_layanan');

        // ===== Keuntungan hari ini by payment_type (qris & cash) =====
        $sumTodayByPayment = function (string $paymentType) use ($today) {
            return (int) Transaction::leftJoin('peminjaman_ruangan', 'peminjaman_ruangan.transaction_id', '=', 'transactions.id')
                ->where('transactions.payment_type', $paymentType)
                ->whereDate('transactions.created_at', $today)
                ->where('transactions.status', 'selesai')
                ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN peminjaman_ruangan.transaction_id IS NOT NULL
                            THEN COALESCE(peminjaman_ruangan.biaya_sewa,0) + COALESCE(transactions.biaya_layanan,0)
                        ELSE COALESCE(transactions.biaya_layanan,0)
                    END
                ), 0) AS total_keuntungan
            ")
                ->value('total_keuntungan');
        };

        $keuntunganTefaQris  = $sumTodayByPayment('qris');
        $keuntunganTerasQris = $keuntunganTefaQris;

        $keuntunganTefaCash  = $sumTodayByPayment('cash');
        $keuntunganTerasCash = $keuntunganTefaCash;

        return view('fast-menu.dashboard', [
            'total_price_today'          => $totalPriceToday,
            'totalPrice'                 => $totalPrice,
            'totalProfitToday'           => $totalProfitToday,
            'totalCash'                  => $totalCash,
            'totalQris'                  => $totalQris,
            'chartDataJson'              => $chartDataJSON,
            'totalSpend'                 => $totalSpend,
            'chartKeuntungan'            => $keuntungan,
            'pengaturan'                 => $pengaturan,
            'total_peminjaman'           => $totalPeminjaman,
            'calender'                   => $calender,
            'keuntungan_tefa_today_cash' => $keuntunganTefaCash,
            'keuntungan_teras_today_cash' => $keuntunganTerasCash,
            'keuntungan_tefa_today_qris' => $keuntunganTefaQris,
            'keuntungan_teras_today_qris' => $keuntunganTerasQris,
            'keuntungan_tefa_monthly'    => $keuntunganTefaBulanIni,
            'keuntungan_teras_monthly'   => $keuntunganTerasBulanIni,
            'keuntungan_per_bulan'       => $keuntunganPerBulan,
        ]);
    }
}
