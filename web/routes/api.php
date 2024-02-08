<?php

use App\Http\Controllers\API\ApiAuthController;
use App\Http\Controllers\API\ApiMenuController;
use App\Http\Controllers\API\ApiTransaksiController;
use App\Http\Controllers\API\TransactionController as APITransactionController;
use App\Http\Controllers\TestApiController;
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

// admin web
Route::prefix('/v1')->group(function () {
    Route::post("/kasir/search", [APITransactionController::class, "searchByCustomerName"]);
    Route::post("/transaction/pay", [APITransactionController::class, 'transactionPay'])->name('transactions.pay');

});

// Route Login
Route::prefix('/v1/validate')->group(function () {
    // waiter
    Route::post('/loginWaiter', [ApiAuthController::class, 'loginUser']);
});

Route::prefix('/v1/transaction')->group(function () {
    // waiter
    Route::post('/', [ApiTransaksiController::class, 'processOrder']);

    // Retrieve transactions in waiting status
    Route::get('/getTransaction', [ApiTransaksiController::class, 'pesananDiproses']);
});

Route::prefix('/v1/menu')->group(function () {
    // List Category of Product;
    Route::get('/productAll', [ApiMenuController::class, 'product']);
    Route::get('/food', [ApiMenuController::class, 'product_food']);
    Route::get('/drink', [ApiMenuController::class, 'product_drink']);
});


Route::get('test', [TestApiController::class, 'test']);