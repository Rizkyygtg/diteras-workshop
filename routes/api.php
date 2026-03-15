<?php

use App\Events\KonfirmasiPesananEvent;
use App\Http\Controllers\API\ApiAuthController;
use App\Http\Controllers\API\ApiMenuController;
use App\Http\Controllers\API\ApiTransaksiController;
use App\Http\Controllers\API\ConfirmTransactionController;
use App\Http\Controllers\API\MobileTransaction;
use App\Http\Controllers\API\TransactionController as APITransactionController;
use App\Http\Controllers\PeminjamanController;
use App\Models\DetailTransaction;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ── Auth & User ───────────────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->get('/user', fn(Request $request) => $request->user());

// ── Validate / Auth ───────────────────────────────────────────────────────────
Route::prefix('/v2/validate')->group(function () {
    Route::get('/profileShow',          [MobileTransaction::class,  'tampilProfile']);
    Route::post('/getTokenCustomer',    [ApiAuthController::class,  'getToken']);
    Route::post('/customerAccount',     [ApiAuthController::class,  'editCustomer']);
    Route::post('/login',               [ApiAuthController::class,  'loginUser']);
    Route::post('/register',            [ApiAuthController::class,  'registerUser']);
    Route::post('/verifKode',           [ApiAuthController::class,  'verifKode']);
    Route::get('/verified/{id}',        [ApiAuthController::class,  'verified'])->name('verifiedEmail');
    Route::get('/transaction/list',     [APITransactionController::class, 'findDetailTRansactionByStatus']);
});

// ── Admin Web ─────────────────────────────────────────────────────────────────
Route::prefix('/v1')->group(function () {
    Route::post('/kasir/search',            [APITransactionController::class, 'searchByCustomerName'])->name('search-transactions');
    Route::post('/transaction/pay',         [APITransactionController::class, 'transactionPay'])->name('transactions.pay');
    Route::get('/transaction/list',         [APITransactionController::class, 'findDetailTRansactionByStatus']);
    Route::post('/peminjaman/pesanan/pay',  [PeminjamanController::class,     'proses_pesanan'])->name('peminjaman.pesanan.pay');
});

// ── Transaction ───────────────────────────────────────────────────────────────
Route::prefix('/v2/transaction')->group(function () {
    // Order processing
    Route::post('/',                    [ApiTransaksiController::class,     'processOrder']);
    Route::post('/transaksiCustomer',   [MobileTransaction::class,          'transaksiCustomer']);
    Route::post('/OnlineDitempat',      [MobileTransaction::class,          'transaksiCustomerOnlineDiTempat']);
    Route::post('/kodeTrToQrCode',      [MobileTransaction::class,          'selectKodeTr']);

    // Status customer
    Route::get('/menunggu',             [MobileTransaction::class, 'pesananMenunggu']);
    Route::get('/diproses',             [MobileTransaction::class, 'pesananDiproses']);
    Route::get('/dikirim',              [MobileTransaction::class, 'pesananDikirim']);
    Route::get('/selesai',              [MobileTransaction::class, 'pesananSelesai']);
    Route::get('/konfirmasi',           [MobileTransaction::class, 'pesananKonfirmasi']);

    // Kurir
    Route::post('/konfirmasiOrderKurir', [MobileTransaction::class, 'prosesKurir']);
    Route::get('/kurir/pendapatan',      [MobileTransaction::class, 'getPendapatanKurir']);

    // Kitchen / waiter
    Route::get('/getTransaction',           [ApiTransaksiController::class,     'pesananDiproses']);
    Route::get('/getWaitingCooking',        [ConfirmTransactionController::class,'pesananMemasak']);
    Route::get('/getCook',                  [ConfirmTransactionController::class,'pesananSelesai']);
    Route::post('/confirmToCookAndServed',  [ConfirmTransactionController::class,'prosesPesanan']);
    Route::post('/cancelled/transaksi',     [ConfirmTransactionController::class,'cancelledTransaksi']);

    // Pricing & location
    Route::get('/customer/biayaKurir',  [APITransactionController::class, 'getBiayaKurir']);
    Route::get('/customer/unitGedung',  [APITransactionController::class, 'getUnitGedung']);
});

// ── Menu ──────────────────────────────────────────────────────────────────────
Route::prefix('/v2/menu')->group(function () {
    Route::get('/productAll/{category}/{keyword?}', [ApiMenuController::class, 'product'])
        ->where('category', '.*')->where('keyword', '.*');
    Route::get('/food',  [ApiMenuController::class, 'product_food']);
    Route::get('/drink', [ApiMenuController::class, 'product_drink']);
});

// ── Misc ──────────────────────────────────────────────────────────────────────
Route::get('/v2/noMeja', [ConfirmTransactionController::class, 'getAllNoMeja']);
Route::get('/version',   [ApiAuthController::class, 'getLastVersion']);

// ── Dashboard Summary ─────────────────────────────────────────────────────────
// Query params opsional: from & to (format Y-m-d)
// Contoh: /api/dashboard-summary?from=2026-02-01&to=2026-02-28
Route::get('/dashboard-summary', function (Request $request) {

    $from = $request->filled('from') ? Carbon::parse($request->from)->startOfDay() : now()->startOfMonth();
    $to   = $request->filled('to')   ? Carbon::parse($request->to)->endOfDay()     : now()->endOfMonth();

    $baseQuery = fn() => DetailTransaction::with('menu')
        ->whereHas('transaction', fn($q) => $q->where('status', 'selesai')
            ->whereBetween('created_at', [$from, $to])
        )->get();

    $details = $baseQuery();

    $kategori_top        = $details->groupBy('menu.category')->map(fn($i) => $i->sum('qty'))->sortDesc();
    $kategori_rupiah     = $details->groupBy('menu.category')->map(fn($i) => $i->sum('sub_total'))->sortDesc();
    $product_top         = $details->groupBy('menu.name')->map(fn($i) => $i->sum('qty'))->sortDesc()->take(10);
    $product_top_nominal = $details->groupBy('menu.name')->map(fn($i) => $i->sum('sub_total'))->sortDesc()->take(10);

    $penjualan = collect(range(1, 12))
        ->mapWithKeys(fn($m) => [date('F', mktime(0, 0, 0, $m, 10)) => 0])
        ->merge(
            Transaction::where('status', 'selesai')
                ->selectRaw('MONTH(created_at) as month, SUM(total_price_final) as total')
                ->whereYear('created_at', $from->year)
                ->groupBy('month')
                ->orderBy('month')
                ->get()
                ->mapWithKeys(fn($item) => [date('F', mktime(0, 0, 0, $item->month, 10)) => $item->total])
        );

    return response()->json([
        'status' => 'success',
        'from'   => $from->format('Y-m-d'),
        'to'     => $to->format('Y-m-d'),
        'data'   => compact('kategori_top', 'kategori_rupiah', 'product_top', 'product_top_nominal', 'penjualan'),
    ]);
});