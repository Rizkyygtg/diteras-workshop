<?php

use App\Http\Controllers\API\TransactionController as APITransactionController;
use App\Http\Controllers\TestApiController;
use App\Http\Controllers\TransactionController;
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
    Route::post("/kasir/search", [APITransactionController::class, "searchByCustomerName"])->name('search-transactions');
    Route::post("/transaction/pay", [APITransactionController::class, 'transactionPay'])->name('transactions.pay');
    Route::get("/transaction/list" , [APITransactionController::class , "findDetailTRansactionByStatus"]);
});


Route::get('test', [TestApiController::class, 'test']);