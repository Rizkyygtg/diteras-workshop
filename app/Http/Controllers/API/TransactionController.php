<?php

namespace App\Http\Controllers\API;

use App\Exceptions\BadRequestException;
use App\Exceptions\WebException;
use App\Http\Controllers\Controller;
use App\Models\DetailTransaction;
use App\Models\NoMeja;
use App\Models\Transaction;
use App\Utils\Helper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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


        if ($request->has('id_transaksi')) {

            $this->validate($request, [
                'total_price' => 'required|numeric',
                'total_pay' => 'required|numeric',
                'id_transaksi' => 'required',
                'table_id' => 'required',
                'payment_type' => 'required'
            ]);

            $totalPrice = $request->input('total_price');
            $totalPay = $request->input('total_pay');

            try {
                //code...
                $transaction = Transaction::where('id', $request->input('id_transaksi'))->with('detailTransaction', 'detailTransaction.menu')->first();
                // if ($transaction->status == 'done') {
                //     throw new BadRequestException('Ops transaksi sudah dibayar');
                // }
                // foreach ($transaction->detailTransaction as $key => $value) {
                //     # code...
                //     if ($value->status != 'served') {
                //         throw new BadRequestException($value->menu->name . ' Belum disajikan ke customer mohon cek terlebih dahulu pada sisi pemasak');
                //     }
                // }

                $transaction->total_pay = $totalPay;
                $transaction->total_return = $totalPay - $totalPrice;
                $transaction->status = 'done';

                if ($request->table_id != null || $request->table_id != '') {
                    $transaction->table_id = $request->table_id;

                    $nomeja = NoMeja::find($request->table_id);
                    $nomeja->status = 'unready';
                    $nomeja->save();
                }

                $transaction->payment_type = $request->input('payment_type');
                $transaction->save();
                return Helper::successResponse($transaction, 'success pay', 200, true);
            } catch (\Throwable $th) {
                //throw $th;
                throw new BadRequestException($th->getMessage());
            }
        } else {
            $this->validate($request, [
                'total_price' => 'required|numeric',
                'total_pay' => 'required|numeric',
                // 'id' => 'required',
                'customer' => 'required',
                'payment_type' => 'required'
            ]);
            // Buat random number sebanyak 8 digit
            $idTr = "TRK" . rand(10000000, 99999999);

            $totalPrice = $request->input('total_price');
            $totalPay = $request->input('total_pay');
            if ($totalPay < $totalPrice) {
                throw new BadRequestException('total pembayaran kurang');
            }

            try {
                //code...
                $transaction = new Transaction;
                $transaction->id = $idTr;
                $transaction->total_pay = $totalPay;
                $transaction->total_price = $totalPrice;
                $transaction->total_return = $totalPay - $totalPrice;
                $transaction->status_pesanan = 1;
                // $transaction->waiter_id = Auth::user()->id;

                // cek jika ada table id
                if ($request->has('table_id') && $request->input('table_id') != '') {
                    $transaction->table_id = $request->input('table_id');

                    $transaction->waiter_id = "c756761a-4550-4901-849b-e98fe0d02549";

                    // update status no meja
                    $nomeja = NoMeja::find($request->input('table_id'));
                    $nomeja->status = 'unready';
                    $nomeja->save();
                }

                $transaction->status = "done";
                $transaction->customer_name = $request->customer;
                $transaction->payment_type = $request->input('payment_type');
                $transaction->save();

                // ubah status no meja
                // $nomeja = NoMeja::find($request->input('table_id'));

                foreach ($request->input('cart') as $key => $value) {
                    $detailTransaction = new DetailTransaction;
                    $detailTransaction->transaction_id = $transaction->id;
                    $detailTransaction->menu_id = $value['id'];
                    $detailTransaction->qty = $value['qty'];
                    $detailTransaction->sub_total = $value['sub_total'];
                    $detailTransaction->status = $value['type'] == "siap saji" ? 'served' : 'waiting_for_cooking';
                    $detailTransaction->save();
                }

                return Helper::successResponse($transaction, 'success pay', 200, true);
            } catch (\Throwable $th) {
                //throw $th;
                throw new BadRequestException($th->getMessage());
            }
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
}
