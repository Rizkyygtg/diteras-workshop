<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaction;
use App\Models\NoMeja;
use App\Models\Table;
use App\Models\Transaction;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Middleware\ApiKeyMiddleware;
use Illuminate\Support\Facades\Validator;

class ConfirmTransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware(ApiKeyMiddleware::class);
    }

    public function prosesKurir(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'id_transaction' => 'required|exists:transactions,id',
            'id_kurir' => 'required|exists:users,id',
        ]);

        if ($validation->fails()) {
            return $this->sendMassage($validation->errors()->first(), 400, false);
        }

        $transaction = Transaction::find($request->id_transaction);
        $transaction->status = 'selesai';
        $transaction->kurir_id = $request->id_kurir;
        $transaction->save();

        return $this->sendMassage('Pesanan berhasil diproses', 200, true);
    }

    public function prosesPesanan(Request $request)
    {
        // $kantin = $request->idUser;
        $kode = $request->kode;
        $kodeMenu = $request->kode_menu;
        $kodeTransaksi = $request->kode_tr;
        $kodeTable = $request->kode_table;

        if ($kode == '1') {
            if (isset($kodeMenu, $kodeTransaksi)) {
                $statusKonfirm = DetailTransaction::join('menus', 'detail_transaction.menu_id', '=', 'menus.id')
                    ->join('transactions', 'detail_transaction.transaction_id', '=', 'transactions.id')
                    ->select('detail_transaction.status', 'detail_transaction.menu_id', 'transactions.waiter_id')
                    ->where('detail_transaction.transaction_id', $kodeTransaksi)
                    ->where('detail_transaction.menu_id', $kodeMenu)
                    // ->where('transactions.waiter_id', $kantin)
                    ->first();
                // dd($statusKonfirm);
                if (isset($statusKonfirm)) {
                    // $kodeIdKantin = $statusKonfirm->id_kantin;
                    $kodeMenus = $statusKonfirm->menu_id;
                    $status = $statusKonfirm->status;

                    if ($status == "waiting_for_cooking") {
                        $update_status = "cook";
                        DetailTransaction::where('menu_id', $kodeMenus)->where('transaction_id', $kodeTransaksi)->update([
                            'status' => $update_status,
                        ]);
                        // if (isset($transaksiCustomer->Customer->token_fcm)) {
                        //     $this->service->sendNotifToSpesidicToken($transaksi->Customer->token_fcm, Notification::create("Pesanan sedang diproses", "Kantin Sedang memasak pesanan kamu"), [
                        //         'kode_tr' => $kodeTransaksi,
                        //     ]);
                        // } else {
                        //     // user belum memiliki token
                        // }
                        // kirim notif ke customer menjadi memasak
                        // return $this->sendMassage("Pesanan Sedang Dimasak", 200, true);
                    } else {
                        return $this->sendMassage('Anda sudah memproses pesanan', 400, false);
                    }
                }
                // return $this->sendMassage('Kode transaksi tidak sesuai', 404, false);
            }

            $validatePesanan = DetailTransaction::select('detail_transaction.status', 'detail_transaction.menu_id')->where('detail_transaction.transaction_id', $kodeTransaksi)->get()->toArray();

            foreach ($validatePesanan as $key => $value) {
                if ($value['status'] != null) {
                    if ($value['status'] == 'cook' || $value['status'] == 'served') {
                        $valid = true;
                    } else {
                        $valid = false;
                        break;
                    }
                } else {
                    $valid = false;
                    break;
                }
            }

            $temp = [
                'valid' => $valid
            ];

            array_push($validatePesanan, $temp);

            if ($valid == true) {
                Transaction::where('id', $kodeTransaksi)->update([
                    'status_pesanan' => '2',
                ]);
            }

            return $validatePesanan;
        } elseif ($kode == '2') {
            if (isset($kodeMenu, $kodeTransaksi)) {
                $statusKonfirm = DetailTransaction::join('menus', 'detail_transaction.menu_id', '=', 'menus.id')
                    ->join('transactions', 'detail_transaction.transaction_id', '=', 'transactions.id')
                    ->select('detail_transaction.status', 'detail_transaction.menu_id', 'transactions.waiter_id')
                    ->where('detail_transaction.transaction_id', $kodeTransaksi)
                    ->where('detail_transaction.menu_id', $kodeMenu)
                    // ->where('transactions.waiter_id', $kantin)
                    ->first();
                // dd($statusKonfirm);
                if (isset($statusKonfirm)) {
                    // $kodeIdKantin = $statusKonfirm->id_kantin;
                    $kodeMenus = $statusKonfirm->menu_id;
                    $status = $statusKonfirm->status;

                    if ($status == "cook") {
                        $konfirm_status = "served";
                        DetailTransaction::where('menu_id', $kodeMenus)->where('transaction_id', $kodeTransaksi)->update([
                            'status' => $konfirm_status,
                        ]);
                        // if (isset($transaksiCustomer->Customer->token_fcm)) {
                        //     $this->service->sendNotifToSpesidicToken($transaksi->Customer->token_fcm, Notification::create("Pesanan sedang diproses", "Kantin Sedang memasak pesanan kamu"), [
                        //         'kode_tr' => $kodeTransaksi,
                        //     ]);
                        // } else {
                        //     // user belum memiliki token
                        // }
                        // kirim notif ke customer menjadi memasak
                        // return $this->sendMassage("Pesanan sudah di sajikan", 200, true);
                    } else {
                        return $this->sendMassage('Anda sudah memproses pesanan', 400, false);
                    }
                }
                // return $this->sendMassage('Kode transaksi tidak sesuai', 404, false);
            }

            $validatePesanan = DetailTransaction::select('detail_transaction.status', 'detail_transaction.menu_id')->where('detail_transaction.transaction_id', $kodeTransaksi)->get()->toArray();

            foreach ($validatePesanan as $key => $value) {
                if ($value['status'] != null) {
                    if ($value['status'] == 'served') {
                        $valid = true;
                    } else {
                        $valid = false;
                        break;
                    }
                } else {
                    $valid = false;
                    break;
                }
            }

            $temp = [
                'valid' => $valid
            ];

            array_push($validatePesanan, $temp);
            $noMeja = Table::select("id")->where('number_table', $kodeTable)->first();

            if ($valid == true) {
                Transaction::where('id', $kodeTransaksi)->update([
                    'status_pesanan' => '3',
                ]);

                DetailTransaction::where('transaction_id', $kodeTransaksi)->update([
                    'additional_qty' => null,
                ]);

                $nomeja = NoMeja::find($noMeja->id);
                $nomeja->status = 'ready';
                $nomeja->save();
            }

            return $validatePesanan;
        }
    }

    public function pesananMemasak(Request $request)
    {
        $token = $request->bearerToken();
        $user = User::where('token', $token)->first();


        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        $transaksi = Transaction::with('table', 'detail_transaction.menu')
            ->selectRaw('transactions.*, DATE_FORMAT(transactions.created_at, "%Y-%m-%d") as tanggal')
            ->selectRaw('transactions.*, TIME_FORMAT(transactions.created_at, "%H:%i:%s") as jam')
            ->where('transactions.status_pesanan', '1')
            ->orderBy('transactions.created_at', 'desc')
            ->get()
            ->map(function ($item) {
                $item['created_at'] = Carbon::parse($item['created_at'])->format('Y-m-d H:i:s');
                $item['updated_at'] = Carbon::parse($item['updated_at'])->format('Y-m-d H:i:s');

                // Mengubah id table menjadi number_table
                $item['table_id'] = $item['table']['number_table']??null;
                unset($item['table']);

                foreach ($item['detail_transaction'] as &$detail) {
                    $detail['created_at'] = Carbon::parse($detail['created_at'] ?? now())->format('Y-m-d H:i:s');
                    $detail['updated_at'] = Carbon::parse($detail['updated_at'] ?? now())->format('Y-m-d H:i:s');

                    $detail['name'] = $detail['menu']['name'] ?? null;
                    $detail['category'] = $detail['menu']['category'] ?? null;
                    $detail['price'] = $detail['menu']['price'] ?? null;
                    $detail['picture'] = $detail['menu']['picture'] ?? null;

                    unset($detail['menu']);
                }

                return $item;
            });




        // dd($transaksi);

        $result = [];

        foreach ($transaksi as $key => $value) {
            $temp = [
                'transaksi' => $value,
            ];
            $result[] = $temp;
        }

        return $this->sendMassage($result, 200, true);
    }

    public function pesananSelesai(Request $request)
    {
        $token = $request->bearerToken();
        $user = User::where('token', $token)->first();


        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        $transaksi = Transaction::with('table', 'detail_transaction.menu')
            ->selectRaw('transactions.*, DATE_FORMAT(transactions.created_at, "%Y-%m-%d") as tanggal')
            ->selectRaw('transactions.*, TIME_FORMAT(transactions.created_at, "%H:%i:%s") as jam')
            ->where('transactions.status_pesanan', '2')
            ->orderBy('transactions.created_at', 'desc')
            ->get()
            ->map(function ($item) {
                $item['created_at'] = Carbon::parse($item['created_at'])->format('Y-m-d H:i:s');
                $item['updated_at'] = Carbon::parse($item['updated_at'])->format('Y-m-d H:i:s');

                // Mengubah id table menjadi number_table
                $item['table_id'] = $item['table']['number_table']??null;
                unset($item['table']);

                foreach ($item['detail_transaction'] as &$detail) {
                    $detail['created_at'] = Carbon::parse($detail['created_at'] ?? now())->format('Y-m-d H:i:s');
                    $detail['updated_at'] = Carbon::parse($detail['updated_at'] ?? now())->format('Y-m-d H:i:s');

                    $detail['name'] = $detail['menu']['name'] ?? null;
                    $detail['category'] = $detail['menu']['category'] ?? null;
                    $detail['price'] = $detail['menu']['price'] ?? null;
                    $detail['picture'] = $detail['menu']['picture'] ?? null;

                    unset($detail['menu']);
                }

                return $item;
            });



        $result = [];

        foreach ($transaksi as $key => $value) {
            $temp = [
                'transaksi' => $value,
            ];
            $result[] = $temp;
        }

        return $this->sendMassage($result, 200, true);

    }

    public function getAllNoMeja()
    {
        $noMeja = Table::where('status', 'ready')
            ->orderBy('number_table', 'ASC')
            ->get();

        return $this->sendMassage($noMeja, 200, true);
    }

    public function sendMassage($text, $kode, $status)
    {
        return response()->json([
            'data' => $text,
            'code' => $kode,
            'status' => $status
        ], $kode);
    }
}
