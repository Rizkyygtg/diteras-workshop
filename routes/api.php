<?php

use App\Events\KonfirmasiPesananEvent;
use App\Http\Controllers\API\ApiAuthController;
use App\Http\Controllers\API\ApiMenuController;
use App\Http\Controllers\API\ApiTransaksiController;
use App\Http\Controllers\API\ConfirmTransactionController;
use App\Http\Controllers\API\MobileTransaction;
use App\Http\Controllers\API\TransactionController as APITransactionController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\TestApiController;
use App\Models\Peminjaman;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('/v1')->group(function () {
});

Route::get('/tes-broadcast', function () {
    $transaction = Transaction::with(['customer', 'gedung'])->where('id', 'TRK97223805')->where('status', 'menunggu')
    ->with('detailTransaction.menu')
    ->orderBy('created_at', 'desc')
    ->first();

    event(new KonfirmasiPesananEvent(json_encode($transaction)));

    return response()->json([
        'message' => 'Event has been sent!'
    ]);
});

// admin web
Route::prefix('/v1')->group(function () {
    Route::post("/kasir/search", [APITransactionController::class, "searchByCustomerName"])->name('search-transactions');
    Route::post("/transaction/pay", [APITransactionController::class, 'transactionPay'])->name('transactions.pay');
    Route::get("/transaction/list", [APITransactionController::class, "findDetailTRansactionByStatus"]);
    Route::post("/peminjaman/pesanan/pay", [PeminjamanController::class, 'proses_pesanan'])->name('peminjaman.pesanan.pay');
});

Route::prefix('/v2/validate')->group(function () {
    // show profile and token
    Route::get('/profileShow', [MobileTransaction::class, 'tampilProfile']);
    Route::post('/getTokenCustomer', [ApiAuthController::class, 'getToken']);
    Route::post('/customerAccount', [ApiAuthController::class, 'editCustomer']);

    // Login waiter Chef
    Route::post('/login', [ApiAuthController::class, 'loginUser']);
    Route::post('/register', [ApiAuthController::class, 'registerUser']);
    Route::post('/verifKode', [ApiAuthController::class, 'verifKode']);
    Route::get('/verified/{id}', [ApiAuthController::class, 'verified'])->name('verifiedEmail');

    // get Detail Transaction
    Route::get("/transaction/list", [APITransactionController::class, "findDetailTRansactionByStatus"]);
});

Route::prefix('/v2/transaction')->group(function () {
    // waiter
    Route::post('/', [ApiTransaksiController::class, 'processOrder']);

    // Trasaction mobile
    Route::post('/transaksiCustomer', [MobileTransaction::class, 'transaksiCustomer']);
    Route::post('/OnlineDitempat', [MobileTransaction::class, 'transaksiCustomerOnlineDiTempat']);

    // Button Request Transaksi terbaru
    Route::post('/kodeTrToQrCode', [MobileTransaction::class, 'selectKodeTr']);

    // Retrieve transactions in status customer
    Route::get('/menunggu', [MobileTransaction::class, 'pesananMenunggu']);
    Route::get('/diproses', [MobileTransaction::class, 'pesananDiproses']);
    Route::get('/dikirim', [MobileTransaction::class, 'pesananDikirim']);
    Route::get('/selesai', [MobileTransaction::class, 'pesananSelesai']);
    Route::get('/konfirmasi', [MobileTransaction::class, 'pesananKonfirmasi']);

    // konfirm order kurir
    Route::post('/konfirmasiOrderKurir', [MobileTransaction::class, 'prosesKurir']);

    // Retrieve transactions in waiting status
    Route::get('/getTransaction', [ApiTransaksiController::class, 'pesananDiproses']);

    // get biaya kurir 
    Route::get('/customer/biayaKurir', [APITransactionController::class, 'getBiayaKurir']);

    // get Unit Gedung
    Route::get('/customer/unitGedung', [APITransactionController::class, 'getUnitGedung']);

    // Retrieve transactions 
    Route::get('/getWaitingCooking', [ConfirmTransactionController::class, 'pesananMemasak']);
    Route::get('/getCook', [ConfirmTransactionController::class, 'pesananSelesai']);

    // get pendapatan kurir
    Route::get("/kurir/pendapatan", [MobileTransaction::class, "getPendapatanKurir"]);

    // Button Confirm 
    Route::post('/confirmToCookAndServed', [ConfirmTransactionController::class, 'prosesPesanan']);

    // cancelled transaction
    Route::post('/cancelled/transaksi', [ConfirmTransactionController::class, 'cancelledTransaksi']);
});


Route::prefix('/v2/menu')->group(function () {
    // List Category of Product;
    // Route::get('/productAll/{searchAll?}/', [ApiMenuController::class, 'product'])->where('searchAll', '.*');
    Route::get('/productAll/{category}/{keyword?}', [ApiMenuController::class, 'product'])->where('category', '.*')->where('keyword', '.*');
    // Route::get('/searchProduct/{searchAll?}', [ApiMenuController::class, 'searchProduct'])->where('searchAll', '.*');
    Route::get('/food', [ApiMenuController::class, 'product_food']);
    Route::get('/drink', [ApiMenuController::class, 'product_drink']);
});

Route::get('/v2/noMeja', [ConfirmTransactionController::class, 'getAllNoMeja']);

Route::get("/version", [ApiAuthController::class, "getLastVersion"]);


Route::get('test', [TestApiController::class, 'test']);