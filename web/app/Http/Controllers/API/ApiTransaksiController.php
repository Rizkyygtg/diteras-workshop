<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Middleware\ApiKeyMiddleware;
use App\Models\DetailTransaction;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ApiTransaksiController extends Controller
{
    public function __construct()
    {
        $this->middleware(ApiKeyMiddleware::class);
    }
    public function pesananDiproses(Request $request)
    {
        $token = $request->bearerToken();
        $user = User::where('token', $token)->first();

        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        $transaksi = Transaction::with('detail_transaction.menu')
            ->where('waiter_id', $user->id)
            ->where('status', 'wait')
            ->orderBy('created_at', 'desc') // Assuming the table name is 'transactions'
            ->get()
            ->map(function ($item) {
                // Ubah format 'created_at' dan 'updated_at' pada transaksi utama
                $item['created_at'] = Carbon::parse($item['created_at'])->format('Y-m-d H:i:s');
                $item['updated_at'] = Carbon::parse($item['updated_at'])->format('Y-m-d H:i:s');

                // Ubah format 'created_at' pada setiap detail transaksi
                foreach ($item['detail_transaction'] as &$detail) {
                    $detail['created_at'] = Carbon::parse($detail['created_at'] ?? now())->format('Y-m-d H:i:s');
                    $detail['updated_at'] = Carbon::parse($detail['updated_at'] ?? now())->format('Y-m-d H:i:s');

                    // Tambahkan atribut 'name', 'category', 'price', dan 'picture' dari menu ke detail transaksi
                    $detail['name'] = $detail['menu']['name'] ?? null;
                    $detail['category'] = $detail['menu']['category'] ?? null;
                    $detail['price'] = $detail['menu']['price'] ?? null;
                    $detail['picture'] = $detail['menu']['picture'] ?? null;

                    // Hapus atribut 'menu' yang tidak diperlukan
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


    public function processOrder(Request $request)
    {
        // Mendapatkan data user dari request Bearer token
        $token = $request->bearerToken();
        $user = User::where('token', $token)->first();

        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        // Mendapatkan data transaksi dan detail transaksi dari request
        $detailOrderan = $request->detail_orderan;
        $orderan = $request->orderan;
        $randomNumber = Carbon::now()->getTimestamp() * rand(1, 9);
        $kodeTr = "TRK" . $randomNumber;

        // Cek apakah transaksi sudah ada berdasarkan ID.
        if ($detailOrderan['id']) {
            // Jika transaksi sudah ada, lakukan pembaruan data.
            $transaksi = Transaction::find($detailOrderan['id']);
            $transaksi->update([
                'total_price' => $detailOrderan['total_price'],
                'total_pay' => $detailOrderan['total_pay'],
                'total_return' => $detailOrderan['total_return'],
                // Update atribut lainnya sesuai kebutuhan.
            ]);

            foreach ($orderan as $order) {
                $detailTransaksi = DetailTransaction::where('id', $order['id'])->first();

                $kode_tr = $detailTransaksi->transaction_id;
                if ($detailTransaksi) {
                    $detailTransaksi->update([
                        'qty' => $order['qty'],
                        'sub_total' => $order['sub_total'],
                        'status' => $order['status'],
                        // Update atribut lainnya sesuai kebutuhan.
                    ]);
                } else {
                    // Jika detail transaksi tidak ditemukan, buat yang baru.
                    DetailTransaction::create([
                        'id' => Str::uuid(),
                        'transaction_id' => $kode_tr,
                        'menu_id' => $order['menu_id'],
                        'qty' => $order['qty'],
                        'sub_total' => $order['sub_total'],
                        'status' => $order['status'],
                        // Set atribut lainnya sesuai kebutuhan.
                    ]);
                }

            }
        } else {
            // Jika transaksi belum ada, buat transaksi baru.
            $transaksi = Transaction::create([
                'id' => $kodeTr,
                'customer_name' => $detailOrderan['customer_name'],
                'table_id' => $detailOrderan['table_id'],
                'status' => $detailOrderan['status'],
                'waiter_id' => $detailOrderan['waiter_id'],
                'total_price' => $detailOrderan['total_price'],
                'total_pay' => $detailOrderan['total_pay'],
                'total_return' => $detailOrderan['total_return'],
                // Set atribut lainnya sesuai kebutuhan.
            ]);

            foreach ($orderan as $order) {
                $kodeId = Str::uuid();
                DetailTransaction::create([
                    'id' => $kodeId,
                    'transaction_id' => $kodeTr,
                    'menu_id' => $order['menu_id'],
                    'qty' => $order['qty'],
                    'sub_total' => $order['sub_total'],
                    'status' => $order['status'],
                    // Set atribut lainnya sesuai kebutuhan.
                ]);
            }
        }

        // Respon atau tindakan selanjutnya setelah proses order.
        return $this->sendMassage("Order processed successfully", 200, true);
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
