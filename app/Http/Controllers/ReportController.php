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

        $jumlahTransaksi = Transaction::where('status', 'selesai')
            ->whereDate('created_at', Carbon::now())
            ->count();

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

        $keuntungan = 0;
        $kt = Transaction::with(['peminjaman'])->where('status', 'selesai')
            ->whereDate('created_at', Carbon::now())
            ->get();

        foreach ($kt as $item) {
            if ($item->peminjaman) {
                $keuntungan += (($item->peminjaman->biaya_sewa) + ($item->biaya_layanan));
            } else {
                $keuntungan += ($item->biaya_layanan);
            }
        }

        $tp = Transaction::with('peminjaman')
            ->where('kategori', 'penyewaan')
            ->whereDate('created_at', Carbon::now())
            ->where('status', 'selesai')
            ->get();

        $totalPeminjaman = 0;

        foreach ($tp as $key => $value) {
            $totalPeminjaman += $value->peminjaman->biaya_sewa;
        }



        return view("financials/reports/index", [
            'totalTransaksi' => $totalTransaksi,
            'totalTransaksiByQris' => $totalTransaksiByQris,
            'totalTransaksiByCash' => $totalTransaksiByCash,
            'jumlahTransaksi' => $jumlahTransaksi,
            'keuntunganTefaQris' => $keuntunganTefaQris,
            'keuntunganTerasQris' => $keuntunganTerasQris,
            'keuntunganTefaCash' => $keuntunganTefaCash,
            'keuntunganTerasCash' => $keuntunganTerasCash,
            'keuntungan' => $keuntungan,
            'totalPeminjaman' => $totalPeminjaman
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
        $to = Carbon::parse($request->input('to'))->addSeconds(10);

        $totalTransaksi = Transaction::where('status', 'selesai')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->select(DB::raw('SUM(total_price + biaya_layanan + biaya_kurir + biaya_takeaway) as total'))
            ->value('total');


        $totalTransaksiByQris = Transaction::where('status', 'selesai')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->where('payment_type', 'qris')
            ->select(DB::raw('SUM(total_price + biaya_layanan + biaya_kurir + biaya_takeaway) as total'))
            ->value('total');

        $totalTransaksiByCash = Transaction::where('status', 'selesai')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->where('payment_type', 'cash')
            ->select(DB::raw('SUM(total_price + biaya_layanan + biaya_kurir + biaya_takeaway) as total'))
            ->value('total');

        $jumlahTransaksi = Transaction::where('status', 'selesai')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->count();

        $keuntunganTefaQris = 0;
        $keuntunganTerasQris = 0;
        $detailKeuntunganHariIniQris = Transaction::with(['peminjaman'])->where('payment_type', 'qris')->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)->where('status', 'selesai')->get();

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
        $detailKeuntunganHariIniCash = Transaction::with(['peminjaman'])->where('payment_type', 'cash')->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)->where('status', 'selesai')->get();

        foreach ($detailKeuntunganHariIniCash as $item) {
            if ($item->peminjaman) {
                $keuntunganTefaCash += (($item->peminjaman->biaya_sewa / 2) + ($item->biaya_layanan / 2));
                $keuntunganTerasCash += (($item->peminjaman->biaya_sewa / 2) + ($item->biaya_layanan / 2));
            } else {
                $keuntunganTerasCash += ($item->biaya_layanan / 2);
                $keuntunganTefaCash += ($item->biaya_layanan / 2);
            }
        }

        $keuntungan = 0;
        $kt = Transaction::with(['peminjaman'])->where('status', 'selesai')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->get();

        foreach ($kt as $item) {
            if ($item->peminjaman) {
                $keuntungan += (($item->peminjaman->biaya_sewa) + ($item->biaya_layanan));
            } else {
                $keuntungan += ($item->biaya_layanan);
            }
        }

        $tp = Transaction::with('peminjaman')
            ->where('kategori', 'penyewaan')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->where('status', 'selesai')
            ->get();

        $totalPeminjaman = 0;

        foreach ($tp as $key => $value) {
            $totalPeminjaman += $value->peminjaman->biaya_sewa;
        }

        return view("financials/reports/index", [
            'totalTransaksi' => $totalTransaksi,
            'totalTransaksiByQris' => $totalTransaksiByQris,
            'totalTransaksiByCash' => $totalTransaksiByCash,
            'jumlahTransaksi' => $jumlahTransaksi,
            'keuntunganTefaQris' => $keuntunganTefaQris,
            'keuntunganTerasQris' => $keuntunganTerasQris,
            'keuntunganTefaCash' => $keuntunganTefaCash,
            'keuntunganTerasCash' => $keuntunganTerasCash,
            'keuntungan' => $keuntungan,
            'totalPeminjaman' => $totalPeminjaman,
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
        ]);
    }
}
