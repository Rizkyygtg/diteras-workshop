<?php

namespace App\Http\Controllers\API;

use App\Events\DapurEvent;
use App\Exceptions\BadRequestException;
use App\Exceptions\WebException;
use App\Http\Controllers\Controller;
use App\Models\DetailCatatanMenu;
use App\Models\DetailTransaction;
use App\Models\DiscountTransaction;
use App\Models\Gedung;
use App\Models\Menu;
use App\Models\NoMeja;
use App\Models\Pengaturan;
use App\Models\Transaction;
use App\Utils\Helper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    //


    public function searchByCustomerName(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'customer_name' => 'required',
        ]);

        if ($validator->fails()) {
            throw new BadRequestException($validator->errors()->first());
        }

        $transactions = Transaction::where('customer_name', 'like', '%' . $request->input('customer_name') . '%')
            ->whereDate('created_at', Carbon::now()->toDateString())
            ->where('status', 'wait')
            ->with('detailTransaction', 'detailTransaction.menu', 'table')
            ->orderBy('created_at', 'desc')
            ->get();

        if (sizeof($transactions) > 0) {
            return Helper::successResponse($transactions, 'success fetch data', 200, true);
        }
        throw new BadRequestException("Ops transaksi tidak ditemukan");
    }


    public function transactionPay(Request $request)
    {
        // return $request->all();
        // $this->validate($request, [
        //     'total_price' => 'required|numeric',
        //     'total_pay' => 'required|numeric',
        //     // 'id' => 'required',
        //     'customer' => 'required',
        //     'payment_type' => 'required',
        //     'biaya_layanan' => 'required',
        //     'nomeja' => 'required',
        // ]);
        $messages = [
            'total_price.required' => 'Total harga harus diisi',
            'total_price.numeric' => 'Total harga harus berupa angka',
            'total_pay.required' => 'Total pembayaran harus diisi',
            'total_pay.numeric' => 'Total pembayaran harus berupa angka',
            'customer.required' => 'Nama pelanggan harus diisi',
            'payment_type.required' => 'Tipe pembayaran harus diisi',
            'biaya_layanan.required' => 'Biaya layanan harus diisi',
            'nomeja.required' => 'Nomor meja harus diisi',
        ];

        $validateRules = [
            'total_price' => 'required|numeric',
            'total_pay' => 'required|numeric',
            'customer' => 'required',
            'payment_type' => 'required',
            'biaya_layanan' => 'required',
            'nomeja' => 'required',
        ];


        if ($request->pembayaran == 'bayar_nanti') {
            unset($validateRules['total_pay']);
        }

        $validator = Validator::make($request->all(), $validateRules, $messages);

        if ($validator->fails()) {
            throw new BadRequestException($validator->errors()->first());
        }

        $idTr = "TRK" . date('ymdHis') . rand(1, 99);


        $totalPrice = $request->input('total_price');
        $totalPay = $request->input('total_pay');

        if (($totalPay < $totalPrice) && $request->pembayaran == 'bayar_langsung') {
            throw new BadRequestException('total pembayaran kurang');
        }

        try {
            DB::beginTransaction();
            //code...
            $transaction = new Transaction;
            $transaction->id = $idTr;

            $transaction->total_price_final = $request->total_price;

            $transaction->total_price = $request->total_harga_sebelum_diskon - $request->biaya_layanan - $request->biaya_bungkus;
            $transaction->biaya_takeaway = $request->biaya_bungkus;

            if ($request->pembayaran == "bayar_langsung") {
                $transaction->bayar_nanti = "tidak";
                $transaction->total_pay = $totalPay;
                $transaction->total_return = $totalPay - $totalPrice;
            } else {
                $transaction->bayar_nanti = "ya";
            }

            $transaction->nomeja = $request->nomeja;

            $transaction->biaya_layanan = $request->biaya_layanan;

            $transaction->customer_name = $request->customer;
            $transaction->payment_type = $request->input('payment_type');
            $transaction->tipe_pesanan = 'ditempat';

            $transaction->status = $request->pembayaran == 'bayar_langsung' ? 'selesai' : 'diproses';
            $transaction->save();

            if ($request->pembayaran == 'bayar_langsung') {
                
                if ($request->input('nominalDiskon') != '') {
                    $diskon = new DiscountTransaction;
                    $diskon->transaction_id = $transaction->id;
                    $diskon->amount = $request->input('nominalDiskon');
                    $diskon->type = $request->input('kategoriDiskon') == 'persen' ? 'percent' : 'nominal';
                    $diskon->save();
                }
            }


            // ubah status no meja
            // $nomeja = NoMeja::find($request->input('table_id'));

            foreach ($request->input('cart') as $key => $value) {
                $detailTransaction = new DetailTransaction;
                $detailTransaction->transaction_id = $transaction->id;
                $detailTransaction->menu_id = $value['id'];
                $detailTransaction->qty = $value['qty'];
                $detailTransaction->sub_total = $value['sub_total'];
                $detailTransaction->status = $request->pembayaran == 'bayar_langsung' ? 'selesai' : 'diproses';
                // $detailTransaction->is_canceled = false;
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


            $updateData = Transaction::where('id', $transaction->id)
                ->with(['detailTransaction.menu', 'gedung'])
                ->orderBy('created_at', 'desc')
                ->where('kategori', 'biasa')
                ->first();

            DB::commit();


            // try {
            //     event(new DapurEvent($updateData));
            // } catch (\Throwable $th) {
            //     //throw $th;
            // }

            return Helper::successResponse($transaction, 'success pay', 200, true);
        } catch (\Throwable $th) {
            DB::rollBack();
            //throw $th;
            throw new BadRequestException($th->getMessage());
        }
    }


    public function updateTransaction(Request $request)
    {
        Validator::make($request->all(), [
            'key' => 'required',
            'id_detail'
        ]);

        $data = $request->all();
        $detailTransaction = DetailTransaction::find($data['id_detail']);
        if (isset($detailTransaction)) {
            $detailTransaction->status = $data['key'];
            $detailTransaction->save();
            return Helper::successResponse($detailTransaction, "success update status pesanan", 200, true);
        }
        throw new BadRequestException('id item tidak ditemukan');
    }


    public function findDetailTRansactionByStatus(Request $request)
    {
        $status = $request->get('status');
        if (isset($status)) {
            $detailTransaction = DetailTransaction::where('status', $status)->with('menu')->get();
            return Helper::successResponse($detailTransaction, "success fetch data", 200, true);
        }
        throw new BadRequestException("Ops , please insert status");
    }

    public function getUnitGedung()
    {
        $gedungs = Gedung::all();
        return response()->json([
            'data' => $gedungs,
            'status' => true,
            'message' => 'success fetch data'
        ], 200);
    }

    public function getBiayaKurir()
    {
        // $kurir = Kurir::first();

        $pengaturan = Pengaturan::first();

        return response()->json([
            'data' => $pengaturan,
            'message' => 'success fetch data',
            'code' => 200
        ], 200);
    }
}
