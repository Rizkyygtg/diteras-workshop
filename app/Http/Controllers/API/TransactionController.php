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
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    //

    /**
     * Ambil detail transaksi untuk kasir (dipanggil saat scan QR customer)
     * Route: GET /admin/kasir/transaksi/{id}
     */
    public function getTransaksiKasir($id)
    {
        // Cari transaksi yang belum selesai/dibayar
        $transaction = Transaction::where('id', $id)
            ->whereNotIn('status', ['selesai'])
            ->with(['detailTransaction' => function ($q) use ($id) {
                $q->with('menu')->where('transaction_id', $id);
            }])
            ->first();

        if (!$transaction) {
            // Coba cari tanpa filter status untuk kasih pesan yang tepat
            $exists = Transaction::where('id', $id)->first();
            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi ini sudah selesai/dibayar (status: ' . $exists->status . ').'
                ], 404);
            }
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $transaction
        ]);
    }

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

        $cart = $request->input('cart', []);
        if (empty($cart)) {
            throw ValidationException::withMessages(['cart' => 'Keranjang kosong.']);
        }

        // Normalisasi angka (pastikan integer/float)
        $totalHargaSebelumDiskon = (int) $request->input('total_harga_sebelum_diskon', 0);
        $biayaLayanan            = (int) $request->input('biaya_layanan', 0);
        $biayaBungkus            = (int) $request->input('biaya_bungkus', 0);
        $totalPriceFinal         = (int) $request->input('total_price', 0);
        $paymentType             = $request->input('payment_type'); // 'cash' / 'qris' / dll
        $pembayaran              = $request->input('pembayaran');   // 'bayar_langsung' | lainnya
        $isBayarLangsung         = $pembayaran === 'bayar_langsung';
        $namaCustomer            = (string) $request->input('customer', null);
        $noMeja                  = (string) $request->input('nomeja', null);
        $nominalDiskon           = trim((string) $request->input('nominalDiskon', ''));
        $kategoriDiskon          = (string) $request->input('kategoriDiskon', null); // 'persen' / 'nominal'
        // $idTr                    = (string) $request->input('idTr'); // asumsi dikirim, atau generate di sini

        // Hitung ulang di server untuk mencegah manipulasi:
        // total_price = total_harga_sebelum_diskon - biaya_layanan - biaya_bungkus (sesuai kode lama)
        $totalPrice = max(0, $totalHargaSebelumDiskon - $biayaLayanan - $biayaBungkus);

        // Siapkan array menu_id => qty untuk validasi stok & update stok
        $menuQtyMap = [];
        foreach ($cart as $item) {
            $menuId = Arr::get($item, 'id');
            $qty    = (int) Arr::get($item, 'qty', 0);
            if (!$menuId || $qty <= 0) {
                throw ValidationException::withMessages(['cart' => 'Item keranjang tidak valid.']);
            }
            $menuQtyMap[$menuId] = ($menuQtyMap[$menuId] ?? 0) + $qty;
        }
        $menuIds = array_keys($menuQtyMap);

        // --- 2) Transaksi database atomic ---
        $transaction = DB::transaction(function () use (
            $idTr,
            $isBayarLangsung,
            $paymentType,
            $namaCustomer,
            $noMeja,
            $biayaLayanan,
            $biayaBungkus,
            $totalPrice,
            $totalPriceFinal,
            $nominalDiskon,
            $kategoriDiskon,
            $cart,
            $menuQtyMap,
            $totalPay,
            $menuIds
        ) {
            // 2a) Lock stok untuk validasi (hindari race condition)
            $menus = Menu::whereIn('id', $menuIds)
                ->lockForUpdate()
                ->get(['id', 'stock']);

            // Pastikan semua menu ditemukan
            if (count($menus) !== count($menuIds)) {
                throw ValidationException::withMessages(['cart' => 'Ada item menu yang tidak ditemukan.']);
            }

            // Validasi stok cukup
            foreach ($menus as $m) {
                $need = $menuQtyMap[$m->id];
                if ($m->stock < $need) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok menu #{$m->id} tidak mencukupi. Tersisa {$m->stock}, butuh {$need}."
                    ]);
                }
            }

            // 2b) Buat Transaction
            /** @var Transaction $trx */
            $trx = new Transaction;
            $trx->id                = $idTr;                // atau Str::uuid()
            $trx->total_price_final = $totalPriceFinal;
            $trx->total_price       = $totalPrice;
            $trx->biaya_takeaway    = $biayaBungkus;
            $trx->biaya_layanan     = $biayaLayanan;
            $trx->customer_name     = $namaCustomer;
            $trx->payment_type      = $paymentType;
            $trx->tipe_pesanan      = 'ditempat';
            $trx->nomeja            = $noMeja;
            $trx->status            = $isBayarLangsung ? 'selesai' : 'diproses';
            $trx->bayar_nanti       = $isBayarLangsung ? 'tidak' : 'ya';

            // Jika bayar langsung, hitung total_pay & total_return di server
            if ($isBayarLangsung) {
                // Anda bisa ganti logika sesuai bisnis (ambil dari request nominal bayar jika ada)
                // $totalPay           = (int) request('totalPay', $totalPriceFinal);
                $trx->total_pay     = $totalPay;
                $trx->total_return  = max(0, $totalPay - $totalPriceFinal);
            }

            $trx->save();

            // 2c) Simpan diskon (jika ada) – single insert
            if ($isBayarLangsung && $nominalDiskon !== '') {
                DiscountTransaction::create([
                    'transaction_id' => $trx->id,
                    'amount'         => (int) $nominalDiskon,
                    'type'           => ($kategoriDiskon === 'persen') ? 'percent' : 'nominal',
                ]);
            }

            // 2d) Build bulk insert untuk DetailTransaction
            $now = now();
            $statusDetail = $isBayarLangsung ? 'selesai' : 'diproses';

            $detailRows = [];
            $detailIndexByMenu = []; // untuk mapping menu_id => [index2detailRow]
            foreach ($cart as $item) {
                $detailRows[] = [
                    'id'               => (string) \Illuminate\Support\Str::uuid(),
                    'transaction_id'   => $trx->id,
                    'menu_id'          => Arr::get($item, 'id'),
                    'qty'              => (int) Arr::get($item, 'qty', 0),
                    'sub_total'        => (int) Arr::get($item, 'sub_total', 0),
                    'status'           => $statusDetail,
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ];
                $detailIndexByMenu[Arr::get($item, 'id')] = array_key_last($detailRows);
            }

            // Bulk insert detail
            DetailTransaction::insert($detailRows);

            // Ambil kembali detail yang baru diinsert untuk dapatkan id (dengan selector unik)
            $details = DetailTransaction::where('transaction_id', $trx->id)
                ->get(['id', 'menu_id']);

            // Buat map menu_id => detail_id
            $detailIdByMenu = [];
            foreach ($details as $d) {
                $detailIdByMenu[$d->menu_id] = $d->id;
            }

            // 2e) Bulk insert catatan (jika ada)
            $catatanRows = [];
            foreach ($cart as $item) {
                $menuId   = Arr::get($item, 'id');
                $catatans = Arr::get($item, 'catatan', []);
                if (!empty($catatans) && isset($detailIdByMenu[$menuId])) {
                    $detailId = $detailIdByMenu[$menuId];
                    foreach ($catatans as $c) {
                        $catatanRows[] = [
                            // 'id'                    => (string) \Illuminate\Support\Str::uuid(),
                            'detail_transaction_id' => $detailId,
                            'catatan'               => (string) Arr::get($c, 'keterangan', ''),
                            'jumlah'                => (int) Arr::get($c, 'jumlah', 0),
                            'created_at'            => $now,
                            'updated_at'            => $now,
                        ];
                    }
                }
            }
            if (!empty($catatanRows)) {
                DetailCatatanMenu::insert($catatanRows);
            }

            // 2f) Update stok secara efisien (one loop, pakai decrement aman)
            // Karena sudah lockForUpdate & validasi stok, cukup lakukan decrement
            foreach ($menuQtyMap as $menuId => $qty) {
                Menu::where('id', $menuId)->decrement('stock', $qty);
            }

            return $trx;
        });

        // --- 3) Return response ringkas (tanpa eager load berat yang tidak dipakai) ---
        return Helper::successResponse($transaction, 'success pay', 200, true);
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