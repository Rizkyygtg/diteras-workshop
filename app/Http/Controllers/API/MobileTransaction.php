<?php

namespace App\Http\Controllers\API;

use App\Events\KonfirmasiPesananEvent;
use App\Models\DetailTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Middleware\ApiKeyMiddleware;
use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use App\Models\Transaction;
use Illuminate\Support\Facades\Validator;

class MobileTransaction extends Controller
{

    public function __construct()
    {
        $this->middleware(ApiKeyMiddleware::class);
        // $this->service = new NotificationService();
    }

    public function transaksiCustomer(Request $request)
    {

        try {
            $now = Carbon::now();
            // $threePM = $now->copy()->setHour(15)->setMinute(0)->setSecond(0);
            // if ($now->isAfter($threePM)) {
            //     return response()->json("Batas Pelayanan Transaksi adalah Jam 7 pagi hingga Jam 3 sore", 400);
            // }

            $dataDetailOrderan = $request->detail_orderan;
            $dataOrderan = $request->orderan;
            $token = $request->bearerToken();
            // return $token;
            $user = User::where('token', $token)->first();
            $customer_id = $user->id;
            $customer_name = $user->name;
            $gedung = $dataDetailOrderan['gedung_id'];
            // $alamat = $user->alamat;

            // $totalOngkir = Kurir::select('total_biaya_kurir')->where('id_kurir', 3219)->first();

            $today = Carbon::now();

            $idTr = "TRK" . rand(10000000, 99999999);

            $Transaksi = new Transaction();
            $Transaksi->id = $idTr;
            $Transaksi->customer_id = $customer_id;
            $Transaksi->kurir_id = "2";
            $Transaksi->customer_name = $customer_name;
            $Transaksi->gedung_id = $gedung;
            $Transaksi->total_pay = $dataDetailOrderan['total_bayar'];
            $Transaksi->total_price = $dataDetailOrderan['total_harga'];
            $Transaksi->total_return = $dataDetailOrderan['kembalian'];
            $Transaksi->biaya_kurir = $dataDetailOrderan['biaya_kurir'];
            $Transaksi->biaya_layanan = $dataDetailOrderan['biaya_layanan'];
            $Transaksi->tipe_pesanan = 'diluar';
            $Transaksi->status = 'menunggu';
            $Transaksi->payment_type = $dataDetailOrderan['model_pembayaran'];
            $Transaksi->save();
            // $Transaksi->status_konfirm = "1";
            // $Transaksi->status_pesanan = "1";
            // $Transaksi->tanggal = $today;

            // $Transaksi->id_kurir = $dataDetailOrderan['id_kurir'];
            // $Transaksi->status_pengiriman = "proses";

            // $Transaksi->bukti_pengiriman = $dataDetailOrderan['bukti_pengiriman'];
            // $Transaksi->no_meja = 0;
            // $Transaksi->total_biaya_kurir = $totalOngkir->total_biaya_kurir; // set 300 pada setiap 1 transaksi online
            // $Transaksi->expired_at = now()->addMinutes(1);

            foreach ($dataOrderan as $key => $value) {
                // $kantinMenu = Menu::find($value['kode_menu']);
                // $userKantin = User::with('Kantin')->where('id_kantin', $kantinMenu->id_kantin)->first();

                $detail = new DetailTransaction;
                $detail->transaction_id = $Transaksi->id;
                $detail->menu_id = $value['kode_menu'];
                $detail->qty = $value['qty_barang'];
                $detail->sub_total = $value['total_harga_barang'];
                $detail->status = 'diproses';
                $detail->save();
                // $hargaPokokMenu = Menu::where('id_menu', $value['kode_menu'])->first();
                // $detail->subtotal_hargapokok = $hargaPokokMenu->harga_pokok * $value['qty_barang'];
                // $detail->catatan = $value['catatan'];
                // $this->service->sendNotifToSpesidicToken(
                //     $userKantin->token_fcm,
                //     Notification::create('Pesanan Baru', 'Ada Pesanan Baru nih')
                //     ,
                //     [
                //         'detail' => $detail
                //     ]
                // );
            }

            $updateData = Transaction::with(['customer', 'gedung'])->where('id', $Transaksi->id)
            ->with('detailTransaction.menu')
            ->orderBy('created_at', 'desc')
            ->first();
            

            try {
                event(new KonfirmasiPesananEvent(json_encode($updateData)));
            } catch (\Throwable $th) {
                //throw $th;
            }
            // send message to customer
            return $this->sendMassage("Data berhasil di tambahkan", 200, true);
        } catch (\Throwable $th) {
            //throw $th;
            return $this->sendMassage($th->getMessage(), 500, false);
        }
    }

    public function transaksiCustomerOnlineDiTempat(Request $request)
    {

        try {
            $now = Carbon::now();
            // $threePM = $now->copy()->setHour(15)->setMinute(0)->setSecond(0);
            // if ($now->isAfter($threePM)) {
            //     return response()->json("Batas Pelayanan Transaksi adalah Jam 7 pagi hingga Jam 3 sore", 400);
            // }

            $dataDetailOrderan = $request->detail_orderan;
            $dataOrderan = $request->orderan;
            $token = $request->bearerToken();
            // return $token;
            $user = User::where('token', $token)->first();
            $customer_id = $user->id;
            $customer_name = $user->name;
            $alamat = $user->alamat;

            // $totalOngkir = Kurir::select('total_biaya_kurir')->where('id_kurir', 3219)->first();

            $today = Carbon::now();

            $idTr = "TRK" . rand(10000000, 99999999);

            $Transaksi = new Transaction();
            $Transaksi->id = $idTr;
            $Transaksi->customer_id = $customer_id;
            $Transaksi->customer_name = $customer_name;
            $Transaksi->gedung_id = null;
            $Transaksi->total_pay = 0;
            $Transaksi->total_price = $dataDetailOrderan['total_harga'];
            $Transaksi->total_return = 0;
            $Transaksi->biaya_layanan = $dataDetailOrderan['biaya_layanan'];
            $Transaksi->tipe_pesanan = 'ditempat';
            $Transaksi->status = 'menunggu';
            $Transaksi->payment_type = $dataDetailOrderan['model_pembayaran'];
            $Transaksi->save();
            // $Transaksi->status_konfirm = "1";
            // $Transaksi->status_pesanan = "1";
            // $Transaksi->tanggal = $today;

            // $Transaksi->id_kurir = $dataDetailOrderan['id_kurir'];
            // $Transaksi->status_pengiriman = "proses";

            // $Transaksi->bukti_pengiriman = $dataDetailOrderan['bukti_pengiriman'];
            // $Transaksi->no_meja = 0;
            // $Transaksi->total_biaya_kurir = $totalOngkir->total_biaya_kurir; // set 300 pada setiap 1 transaksi online
            // $Transaksi->expired_at = now()->addMinutes(1);

            foreach ($dataOrderan as $key => $value) {
                // $kantinMenu = Menu::find($value['kode_menu']);
                // $userKantin = User::with('Kantin')->where('id_kantin', $kantinMenu->id_kantin)->first();

                $detail = new DetailTransaction;
                $detail->transaction_id = $Transaksi->id;
                $detail->menu_id = $value['kode_menu'];
                $detail->qty = $value['qty_barang'];
                $detail->sub_total = $value['total_harga_barang'];
                $detail->status = 'diproses';
                $detail->save();
                // $hargaPokokMenu = Menu::where('id_menu', $value['kode_menu'])->first();
                // $detail->subtotal_hargapokok = $hargaPokokMenu->harga_pokok * $value['qty_barang'];
                // $detail->catatan = $value['catatan'];
                // $this->service->sendNotifToSpesidicToken(
                //     $userKantin->token_fcm,
                //     Notification::create('Pesanan Baru', 'Ada Pesanan Baru nih')
                //     ,
                //     [
                //         'detail' => $detail
                //     ]
                // );
            }

            $updateData = Transaction::with(['customer', 'gedung'])->where('id', $Transaksi->id)
            ->with('detailTransaction.menu')
            ->orderBy('created_at', 'desc')
            ->first();
            

            try {
                event(new KonfirmasiPesananEvent(json_encode($updateData)));
            } catch (\Throwable $th) {
                //throw $th;
            }

            // send message to customer
            return $this->sendMassage("Data berhasil di tambahkan", 200, true);
        } catch (\Throwable $th) {
            //throw $th;
            return $this->sendMassage($th->getMessage(), 500, false);
        }
    }

    public function selectKodeTr(Request $request)
    {
        $token = $request->bearerToken();
        $user = User::where('token', $token)->first();

        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        $getKodeTransaksi = Transaction::select('id')->where('customer_id', $user->id)->where('tipe_pesanan', "ditempat")->orderBy('created_at', 'desc')
            ->first();

        // return $this->sendMassage($getKodeTransaksi, 200, true);

        if (isset($getKodeTransaksi)) {
            return $this->sendMassage($getKodeTransaksi->id, 200, true);
        } else {
            return $this->sendMassage([], 400, false);
        }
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

    public function pesananMenunggu(Request $request)
    {
        $token = $request->bearerToken();
        $user = User::where('token', $token)->first();

        if (!$user) {
            return response()->json([
                'data' => null,
                'code' => 401,
                'status' => false
            ]);
        }

        $transactions = Transaction::with('detailTransaction.menu')
            ->where('customer_id', $user->id)
            ->where('status', 'menunggu')
            ->orderBy('created_at', 'desc')
            ->get();

        if ($transactions->isEmpty()) {
            return response()->json([
                'data' => [],
                'code' => 200,
                'status' => true
            ]);
        }

        $formattedTransactions = $transactions->map(function ($transaction) {
            return [
                'id' => $transaction->id,
                'total_price' => $transaction->total_price,
                'total_pay' => $transaction->total_pay,
                'total_return' => $transaction->total_return,
                'biaya_kurir' => $transaction->biaya_kurir,
                'biaya_layanan' => $transaction->biaya_layanan,
                'customer_name' => $transaction->customer_name,
                'customer_id' => $transaction->customer_id,
                'payment_type' => $transaction->payment_type,
                'alamat' => $transaction->alamat,
                'nomeja' => $transaction->nomeja,
                'tipe_pesanan' => $transaction->tipe_pesanan,
                'status' => $transaction->status,
                'created_at' => $transaction->created_at,
                'updated_at' => $transaction->updated_at,
                'detail_transaction' => $transaction->detailTransaction->map(function ($detail) {
                    return [
                        'id' => $detail->id,
                        'menu_id' => $detail->menu_id,
                        'transaction_id' => $detail->transaction_id,
                        'qty' => $detail->qty,
                        'sub_total' => $detail->sub_total,
                        'status' => $detail->status,
                        'created_at' => $detail->created_at,
                        'updated_at' => $detail->updated_at,
                        'menu' => [
                            'id' => $detail->menu->id,
                            'name' => $detail->menu->name,
                            'category' => $detail->menu->category,
                            'status' => $detail->menu->status,
                            'harga_jual' => $detail->menu->harga_jual,
                            'harga_beli' => $detail->menu->harga_beli,
                            'picture' => $detail->menu->picture,
                            'created_at' => $detail->menu->created_at,
                            'updated_at' => $detail->menu->updated_at,
                        ]
                    ];
                })
            ];
        });

        return response()->json([
            'data' => $formattedTransactions,
            'code' => 200,
            'status' => true
        ]);
    }

    public function pesananDiproses(Request $request)
    {
        $token = $request->bearerToken();
        $user = User::where('token', $token)->first();

        if (!$user) {
            return response()->json([
                'data' => null,
                'code' => 401,
                'status' => false
            ]);
        }

        $transactions = Transaction::with('detailTransaction.menu')
            ->where('customer_id', $user->id)
            ->where('status', 'diproses')
            ->orderBy('created_at', 'desc')
            ->get();

        if ($transactions->isEmpty()) {
            return response()->json([
                'data' => [],
                'code' => 200,
                'status' => true
            ]);
        }

        $formattedTransactions = $transactions->map(function ($transaction) {
            return [
                'id' => $transaction->id,
                'total_price' => $transaction->total_price,
                'total_pay' => $transaction->total_pay,
                'total_return' => $transaction->total_return,
                'biaya_kurir' => $transaction->biaya_kurir,
                'biaya_layanan' => $transaction->biaya_layanan,
                'customer_name' => $transaction->customer_name,
                'customer_id' => $transaction->customer_id,
                'payment_type' => $transaction->payment_type,
                'alamat' => $transaction->gedung,
                'nomeja' => $transaction->nomeja,
                'tipe_pesanan' => $transaction->tipe_pesanan,
                'status' => $transaction->status,
                'created_at' => $transaction->created_at,
                'updated_at' => $transaction->updated_at,
                'detail_transaction' => $transaction->detailTransaction->map(function ($detail) {
                    return [
                        'id' => $detail->id,
                        'menu_id' => $detail->menu_id,
                        'transaction_id' => $detail->transaction_id,
                        'qty' => $detail->qty,
                        'sub_total' => $detail->sub_total,
                        'status' => $detail->status,
                        'created_at' => $detail->created_at,
                        'updated_at' => $detail->updated_at,
                        'menu' => [
                            'id' => $detail->menu->id,
                            'name' => $detail->menu->name,
                            'category' => $detail->menu->category,
                            'status' => $detail->menu->status,
                            'harga_jual' => $detail->menu->harga_jual,
                            'harga_beli' => $detail->menu->harga_beli,
                            'picture' => $detail->menu->picture,
                            'created_at' => $detail->menu->created_at,
                            'updated_at' => $detail->menu->updated_at,
                        ]
                    ];
                })
            ];
        });

        return response()->json([
            'data' => $formattedTransactions,
            'code' => 200,
            'status' => true
        ]);
    }

    public function pesananDikirim(Request $request)
    {
        $token = $request->bearerToken();
        $user = User::where('token', $token)->first();

        if (!$user) {
            return response()->json([
                'data' => null,
                'code' => 401,
                'status' => false
            ]);
        }

        $transactions = Transaction::with('detailTransaction.menu')
            ->where('customer_id', $user->id)
            ->where('status', 'dikirim')
            ->orderBy('created_at', 'desc')
            ->get();

        if ($transactions->isEmpty()) {
            return response()->json([
                'data' => [],
                'code' => 200,
                'status' => true
            ]);
        }

        $formattedTransactions = $transactions->map(function ($transaction) {
            return [
                'id' => $transaction->id,
                'total_price' => $transaction->total_price,
                'total_pay' => $transaction->total_pay,
                'total_return' => $transaction->total_return,
                'biaya_kurir' => $transaction->biaya_kurir,
                'biaya_layanan' => $transaction->biaya_layanan,
                'customer_name' => $transaction->customer_name,
                'customer_id' => $transaction->customer_id,
                'payment_type' => $transaction->payment_type,
                'alamat' => $transaction->gedung,
                'nomeja' => $transaction->nomeja,
                'tipe_pesanan' => $transaction->tipe_pesanan,
                'status' => $transaction->status,
                'created_at' => $transaction->created_at,
                'updated_at' => $transaction->updated_at,
                'detail_transaction' => $transaction->detailTransaction->map(function ($detail) {
                    return [
                        'id' => $detail->id,
                        'menu_id' => $detail->menu_id,
                        'transaction_id' => $detail->transaction_id,
                        'qty' => $detail->qty,
                        'sub_total' => $detail->sub_total,
                        'status' => $detail->status,
                        'created_at' => $detail->created_at,
                        'updated_at' => $detail->updated_at,
                        'menu' => [
                            'id' => $detail->menu->id,
                            'name' => $detail->menu->name,
                            'category' => $detail->menu->category,
                            'status' => $detail->menu->status,
                            'harga_jual' => $detail->menu->harga_jual,
                            'harga_beli' => $detail->menu->harga_beli,
                            'picture' => $detail->menu->picture,
                            'created_at' => $detail->menu->created_at,
                            'updated_at' => $detail->menu->updated_at,
                        ]
                    ];
                })
            ];
        });

        return response()->json([
            'data' => $formattedTransactions,
            'code' => 200,
            'status' => true
        ]);
    }
    public function pesananSelesai(Request $request)
    {
        $token = $request->bearerToken();
        $user = User::where('token', $token)->first();

        if (!$user) {
            return response()->json([
                'data' => null,
                'code' => 401,
                'status' => false
            ]);
        }

        $transactions = Transaction::with('detailTransaction.menu')
            ->where('customer_id', $user->id)
            ->where('status', 'selesai')
            ->orderBy('created_at', 'desc')
            ->get();

        if ($transactions->isEmpty()) {
            return response()->json([
                'data' => [],
                'code' => 200,
                'status' => true
            ]);
        }

        $formattedTransactions = $transactions->map(function ($transaction) {
            return [
                'id' => $transaction->id,
                'total_price' => $transaction->total_price,
                'total_pay' => $transaction->total_pay,
                'total_return' => $transaction->total_return,
                'customer_name' => $transaction->customer_name,
                'customer_id' => $transaction->customer_id,
                'payment_type' => $transaction->payment_type,
                'alamat' => $transaction->alamat,
                'nomeja' => $transaction->nomeja,
                'tipe_pesanan' => $transaction->tipe_pesanan,
                'status' => $transaction->status,
                'created_at' => $transaction->created_at,
                'updated_at' => $transaction->updated_at,
                'detail_transaction' => $transaction->detailTransaction->map(function ($detail) {
                    return [
                        'id' => $detail->id,
                        'menu_id' => $detail->menu_id,
                        'transaction_id' => $detail->transaction_id,
                        'qty' => $detail->qty,
                        'sub_total' => $detail->sub_total,
                        'status' => $detail->status,
                        'created_at' => $detail->created_at,
                        'updated_at' => $detail->updated_at,
                        'menu' => [
                            'id' => $detail->menu->id,
                            'name' => $detail->menu->name,
                            'category' => $detail->menu->category,
                            'status' => $detail->menu->status,
                            'harga_jual' => $detail->menu->harga_jual,
                            'harga_beli' => $detail->menu->harga_beli,
                            'picture' => $detail->menu->picture,
                            'created_at' => $detail->menu->created_at,
                            'updated_at' => $detail->menu->updated_at,
                        ]
                    ];
                })
            ];
        });

        return response()->json([
            'data' => $formattedTransactions,
            'code' => 200,
            'status' => true
        ]);
    }

    public function pesananKonfirmasi(Request $request)
    {
        $token = $request->bearerToken();
        $user = User::where('token', $token)->first();

        if (!$user) {
            return response()->json([
                'data' => null,
                'code' => 401,
                'status' => false
            ]);
        }

        $transactions = Transaction::with(['detailTransaction.menu', 'customer', 'gedung'])
            ->where('kurir_id', $user->id)
            ->where('status', 'dikirim')
            ->orderBy('created_at', 'desc')
            ->get();

        if ($transactions->isEmpty()) {
            return response()->json([
                'data' => [],
                'code' => 200,
                'status' => true
            ]);
        }

        $formattedTransactions = $transactions->map(function ($transaction) {
            return [
                'id' => $transaction->id,
                'total_price' => $transaction->total_price,
                'total_pay' => $transaction->total_pay,
                'total_return' => $transaction->total_return,
                'biaya_kurir' => $transaction->biaya_kurir,
                'biaya_layanan' => $transaction->biaya_layanan,
                'customer_name' => $transaction->customer_name,
                'nohp' => $transaction->customer->nohp,
                'customer_id' => $transaction->customer_id,
                'payment_type' => $transaction->payment_type,
                'alamat' => $transaction->alamat,
                'nomeja' => $transaction->nomeja,
                'tipe_pesanan' => $transaction->tipe_pesanan,
                'status' => $transaction->status,
                'gedung' => $transaction->gedung ? $transaction->gedung->name : null,
                'created_at' => $transaction->created_at,
                'updated_at' => $transaction->updated_at,
                'detail_transaction' => $transaction->detailTransaction->map(function ($detail) {
                    return [
                        'id' => $detail->id,
                        'menu_id' => $detail->menu_id,
                        'transaction_id' => $detail->transaction_id,
                        'qty' => $detail->qty,
                        'sub_total' => $detail->sub_total,
                        'status' => $detail->status,
                        'created_at' => $detail->created_at,
                        'updated_at' => $detail->updated_at,
                        'menu' => [
                            'id' => $detail->menu->id,
                            'name' => $detail->menu->name,
                            'category' => $detail->menu->category,
                            'status' => $detail->menu->status,
                            'harga_jual' => $detail->menu->harga_jual,
                            'harga_beli' => $detail->menu->harga_beli,
                            'picture' => $detail->menu->picture,
                            'created_at' => $detail->menu->created_at,
                            'updated_at' => $detail->menu->updated_at,
                        ]
                    ];
                })
            ];
        });

        return response()->json([
            'data' => $formattedTransactions,
            'code' => 200,
            'status' => true
        ]);
    }

    public function tampilProfile(Request $request)
    {

        $token = $request->bearerToken();
        $customer = User::where('token', $token)->first();

        if (!$token) {
            return $this->sendMassage('Customer tidak ditemukan', 400, false);
        }
        return $this->sendMassage($customer, 200, true);
    }

    public function getPendapatanKurir(Request $request)
    {
        $token = $request->bearerToken();
        if (isset($token)) {
            $kurir = User::where('token', $token)->first();
            if (isset($kurir)) {
                $pendapatanHariIni = $kurir->total_saldo;
                $pendapatanBulanIni = Transaction::where('kurir_id', $kurir->id)
                    ->whereMonth('created_at', Carbon::now()->month)
                    ->sum('biaya_kurir');
                // return $pendapatanBulanIni;
                return response()->json([
                    'data' => [
                        'month' => (int) $pendapatanBulanIni,
                        'today' => (int) $pendapatanHariIni
                    ],
                    'status' => true,
                    'message' => 'success fetch data'
                ], 200);
            }
            return $this->sendMassage("unauthenticated", 401, false);
        }
        return $this->sendMassage("unauthenticated", 401, false);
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
