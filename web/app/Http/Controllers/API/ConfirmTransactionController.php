<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaction;
use App\Models\NoMeja;
use App\Models\Table;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Middleware\ApiKeyMiddleware;

class ConfirmTransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware(ApiKeyMiddleware::class);
    }

    public function prosesPesanan(Request $request)
    {
        // $kantin = $request->idUser;
        $kode = $request->kode;
        $kodeMenu = $request->kode_menu;
        $kodeTransaksi = $request->kode_tr;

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
                        return $this->sendMassage("Pesanan Sedang Dimasak", 200, true);
                    } else {
                        return $this->sendMassage('Anda sudah memproses pesanan', 400, false);
                    }
                }
                return $this->sendMassage('Kode transaksi tidak sesuai', 404, false);
            }

            // $validatePesanan = DetailTransaction::select('detail_transaction.status', 'detail_transaction.menu_id')->where('detail_transaction.transaction_id', $kodeTransaksi)->get()->toArray();

            // foreach ($validatePesanan as $key => $value) {
            //     if ($value['status'] != null) {
            //         if ($value['status'] == 'cook') {
            //             $valid = true;
            //         } else {
            //             $valid = false;
            //             break;
            //         }
            //     } else {
            //         $valid = false;
            //         break;
            //     }
            // }

            // $temp = [
            //     'valid' => $valid
            // ];

            // array_push($validatePesanan, $temp);

            // if ($valid == true) {
            //     DetailTransaction::where('transaction_id', $kodeTransaksi)->update([
            //         'status_pesanan' => '2',
            //     ]);
            // }

            // return $validatePesanan;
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
                        return $this->sendMassage("Pesanan sudah di sajikan", 200, true);
                    } else {
                        return $this->sendMassage('Anda sudah memproses pesanan', 400, false);
                    }
                }
                return $this->sendMassage('Kode transaksi tidak sesuai', 404, false);
            }

            // $validatePesanan = DetailTransaction::select('detail_transaction.status', 'detail_transaction.menu_id')->where('detail_transaction.transaction_id', $kodeTransaksi)->get()->toArray();

            // foreach ($validatePesanan as $key => $value) {
            //     if ($value['status'] != null) {
            //         if ($value['status'] == 'memasak') {
            //             $valid = true;
            //         } else {
            //             $valid = false;
            //             break;
            //         }
            //     } else {
            //         $valid = false;
            //         break;
            //     }
            // }

            // $temp = [
            //     'valid' => $valid
            // ];

            // array_push($validatePesanan, $temp);

            // if ($valid == true) {
            //     Transaction::where('kode_tr', $kodeTransaksi)->update([
            //         'status_pesanan' => '2',
            //     ]);
            // }

            // return $validatePesanan;
        }
    }

    public function pesananMemasak(Request $request)
    {
        $token = $request->bearerToken();
        $user = User::where('token', $token)->first();


        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        $transaksi = DetailTransaction::join('menus', 'detail_transaction.menu_id', '=', 'menus.id')
            ->join('transactions', 'detail_transaction.transaction_id', '=', 'transactions.id')
            ->join('tables', 'transactions.table_id', '=', 'tables.id')
            ->select('detail_transaction.id', 'detail_transaction.transaction_id', 'detail_transaction.menu_id', 'detail_transaction.sub_total', 'detail_transaction.status', 'detail_transaction.qty', 'menus.name', 'menus.price', 'menus.category', 'menus.picture', 'tables.number_table', 'transactions.customer_name')
            ->selectRaw('DATE_FORMAT(detail_transaction.created_at, "%Y-%m-%d") as tanggal')
            ->selectRaw('TIME_FORMAT(detail_transaction.created_at, "%H:%i:%s") as jam')
            ->where('detail_transaction.status', 'waiting_for_cooking')
            ->orderBy('detail_transaction.created_at', 'desc')
            ->get();



        // dd($transaksi);

        if (sizeof($transaksi) != 0) {

            $result = [];

            foreach ($transaksi as $key => $value) {
                $statusTransaksi = $value['status'];
                $status = null;

                if ($statusTransaksi == 'waiting_for_cooking') {
                    $status = 'Pesanan Baru';
                }

                $temp = [
                    'status' => $status,
                    'transaksi' => $value,
                ];

                $result[] = $temp;

            }

            return $this->sendMassage($result, 200, true);
        } else {
            return $this->sendMassage([], 200, true);
        }
    }

    public function pesananSelesai(Request $request)
    {
        $token = $request->bearerToken();
        $user = User::where('token', $token)->first();


        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        $transaksi = DetailTransaction::join('menus', 'detail_transaction.menu_id', '=', 'menus.id')
            ->join('transactions', 'detail_transaction.transaction_id', '=', 'transactions.id')
            ->join('tables', 'transactions.table_id', '=', 'tables.id')
            ->select('detail_transaction.id', 'detail_transaction.transaction_id', 'detail_transaction.menu_id', 'detail_transaction.sub_total', 'detail_transaction.status', 'detail_transaction.qty', 'menus.name', 'menus.price', 'menus.category', 'menus.picture', 'tables.number_table', 'transactions.customer_name')
            ->selectRaw('DATE_FORMAT(detail_transaction.created_at, "%Y-%m-%d") as tanggal')
            ->selectRaw('TIME_FORMAT(detail_transaction.created_at, "%H:%i:%s") as jam')
            ->where('detail_transaction.status', 'cook')
            ->orderBy('detail_transaction.created_at', 'desc')
            ->get();

        if (sizeof($transaksi) != 0) {

            $result = [];

            foreach ($transaksi as $key => $value) {
                $statusTransaksi = $value['status'];
                $status = null;

                if ($statusTransaksi == 'cook') {
                    $status = 'Proses Memasak';
                }

                $temp = [
                    'status' => $status,
                    'transaksi' => $value,
                ];

                $result[] = $temp;

            }

            return $this->sendMassage($result, 200, true);
        } else {
            return $this->sendMassage([], 200, true);
        }
    }

    public function getAllNoMeja()
    {
        $noMeja = Table::whereNotIn('id', function ($query) {
            $query->select('table_id')
                ->from('transactions')
                ->join('detail_transaction', 'transactions.id', '=', 'detail_transaction.transaction_id')
                ->where('transactions.status', 'wait')
                ->where(function ($query) {
                    $query->where('detail_transaction.status', 'waiting_for_cooking')
                        ->orWhere('detail_transaction.status', 'cook');
                });
        })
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
