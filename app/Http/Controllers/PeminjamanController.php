<?php

namespace App\Http\Controllers;

use App\Models\DetailCatatanMenu;
use App\Models\DetailTransaction;
use App\Models\DiscountTransaction;
use App\Models\Menu;
use App\Models\Peminjaman;
use App\Models\Pengaturan;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class PeminjamanController extends Controller
{

    public function proses(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required',
            'total_harga' => 'required',
            'total_bayar' => 'required',
            'metode_pembayaran' => 'required',
        ]);

        $transaction = Transaction::find($request->transaction_id);

        $total_price = str_replace(',', '', $request->total_harga);

        $total_pay = str_replace(',', '', $request->total_bayar);
        $total_return = $total_pay - $total_price;


        // $transaction->total_price = $total_price - $transaction->biaya_layanan;
        $transaction->total_pay = $total_pay;
        $transaction->total_return = $total_return;
        $transaction->payment_type = $request->metode_pembayaran;

        $nominal_diskon = (int) str_replace(',', '', $request->nominal_diskon);
        if ($nominal_diskon != '' || $nominal_diskon != 0) {
            DiscountTransaction::create([
                'transaction_id' => $transaction->id,
                'amount' => $nominal_diskon,
                'type' => $request->tipe_diskon == 'nominal' ? 'nominal' : 'percent'
            ]);

            $updateNewHargaFinal = $transaction->total_price_final;

            if ($request->tipe_diskon == 'nominal') {
                $updateNewHargaFinal = $updateNewHargaFinal - $nominal_diskon;
            } else {
                $updateNewHargaFinal = $updateNewHargaFinal - ($updateNewHargaFinal * ($nominal_diskon / 100));
            }

            $transaction->total_price_final = $updateNewHargaFinal;
        }


        $transaction->status = 'selesai';
        $transaction->save();

        $detail = DetailTransaction::where('transaction_id', $transaction->id)->get();
        foreach ($detail as $key => $value) {
            if ($value->status != 'dibatalkan') {
                DetailTransaction::where('id', $value->id)->update([
                    "status" => "selesai"
                ]);
            }
        }



        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diselesaikan');
    }

    public function index()
    {

        $transactions = Transaction::with('peminjaman')->where('status', 'diproses')->where('kategori', 'penyewaan')->latest()->get();
        return view('peminjaman.peminjaman', compact('transactions'));
    }

    public function create()
    {

        try {
            $response = Http::get('https://jtinova.com/api/ruangan');
            $ruangan = $response->json();

            $response = Http::get('https://jtinova.com/api/calender');
            $calender = $response->json();
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to fetch rooms: ' . $e->getMessage());
        }

        return view('peminjaman.create', compact('ruangan', 'calender'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ruangan' => 'required',
            'tipe_peminjaman' => 'required',
            'price' => 'required',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'customer_name' => 'required',
        ]);

        // Convert price format from "100,000" or "50,000" to numeric value
        $price = str_replace(',', '', $request->price);

        try {
            $response = Http::post('https://jtinova.com/api/penyewaan', [
                'user_id' => 1,
                'space_id' => $request->ruangan,
                'room_type_id' => $request->tipe_peminjaman,
                "description" => "fasilitas",
                "price" => $price,
                'start_time' => $request->waktu_mulai,
                'end_time' => $request->waktu_selesai,
                'status' => 'approved',
                'path_proof' => null,
            ]);

            if ($response->successful()) {

                $result = $response->json();

                $data = $result['data'];

                $idTr = "TRK" . rand(10000000, 99999999);

                $pengaturan = Pengaturan::first();

                $transaction = new Transaction;
                $transaction->id = $idTr;
                $transaction->total_price = 0;
                $transaction->total_price_final = $price + $pengaturan->biaya_layanan;
                $transaction->total_pay = 0;
                $transaction->total_return = 0;
                $transaction->customer_name = $request->customer_name;
                $transaction->tipe_pesanan = 'ditempat';
                $transaction->kategori = 'penyewaan';
                $transaction->status = 'diproses';
                $transaction->biaya_layanan = $pengaturan->biaya_layanan;
                $transaction->save();

                $peminjaman = new Peminjaman;
                $peminjaman->transaction_id = $transaction->id;
                $peminjaman->biaya_sewa = $price;
                $peminjaman->sewa_id = $data['id'];
                $peminjaman->save();


                return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan');
            }

            return back()->with('error', 'Failed to submit booking request');
        } catch (\Exception $e) {

            // dd($e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function detail($transaction)
    {
        $transaction = Transaction::where('id', $transaction)
            ->with(['detailTransaction.menu', 'peminjaman'])
            ->first();

        try {
            $response = Http::get('https://jtinova.com/api/transaksi-by-id?id=' . $transaction->peminjaman->sewa_id);
            $detail_peminjaman = $response->json();
        } catch (\Exception $e) {
            $detail_peminjaman = null;
        }

        $pengaturan = Pengaturan::first();



        return view('peminjaman.detail', [
            'transaction' => $transaction,
            'detail_peminjaman' => $detail_peminjaman,
            'pengaturan' => $pengaturan
        ]);
    }

    public function pesanan($transaction)
    {
        $transaction = Transaction::with(['detail_transaction.Menu'])->findOrFail($transaction);

        $menus = Menu::where('status', 'available')->get();

        $pengaturan = Pengaturan::first();


        return view('peminjaman.pesanan', [
            'menus' => $menus,
            'pengaturan' => $pengaturan,
            'transaction' => $transaction
        ]);
    }

    public function proses_pesanan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'transaction' => 'required',
            'biaya_layanan' => 'required',
            'cart' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 400);
        }

        DB::beginTransaction();

        try {
            $transaction = Transaction::with(['discount_transaction'])->find($request->transaction['id']);

            $update_price = $transaction->total_price;
            $update_price_final = $transaction->total_price_final;

            foreach ($request->input('cart') as $key => $value) {
                $update_price += $value['sub_total'];
                $update_price_final += $value['sub_total'];

                $detailTransaction = new DetailTransaction;
                $detailTransaction->transaction_id = $transaction->id;
                $detailTransaction->menu_id = $value['id'];
                $detailTransaction->qty = $value['qty'];
                $detailTransaction->sub_total = $value['sub_total'];
                $detailTransaction->status = 'diproses';
                $detailTransaction->save();

                if ($detailTransaction) {
                    $menu = Menu::find($value['id']);
                    $menu->stock = $menu->stock - $value['qty'];
                    $menu->save();
                }

                if (isset($value['catatan'])) {
                    foreach ($value['catatan'] as $ke => $val) {
                        $detailCatatan = new DetailCatatanMenu;
                        $detailCatatan->detail_transaction_id = $detailTransaction->id;
                        $detailCatatan->catatan = $val['keterangan'];
                        $detailCatatan->jumlah = $val['jumlah'];

                        $detailCatatan->save();
                    }
                }
            }

            $transaction->total_price = $update_price;

            // $update_price = $update_price + $transaction->total_price_final + $request->biaya_bungkus;

            $newFinalPrice = $update_price_final + $request->biaya_bungkus;

            if ($transaction->discount_transaction) {
                if ($transaction->discount_transaction->type == 'percent') {
                    $newFinalPrice = $update_price - ($update_price * $transaction->discount_transaction->amount / 100);
                } else {
                    $newFinalPrice = $update_price - $transaction->discount_transaction->amount;
                }
            }

            $transaction->total_price_final = $newFinalPrice;

            $transaction->biaya_takeaway = $transaction->biaya_takeaway + $request->biaya_bungkus;

            $transaction->save();

            DB::commit();

            return response()->json([
                'message' => 'Pesanan berhasil ditambahkan',
                'redirect' => $transaction->kategori == 'biasa' ? route('dapur.show', ['transaction' => $transaction->id]) : route('peminjaman.show', ['transaction' => $transaction->id]),
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            return response()->json(['error' => $th->getMessage()], 400);
        }
    }
}
