<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\SpendingController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\NoAuthMiddleware;
use App\Http\Middleware\RoleAdminMiddleware;
use App\Models\Transaction;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('login');
})->middleware([NoAuthMiddleware::class]);
Route::prefix("admin")->middleware('auth')->group(function () {

    Route::get('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get("kasir", [TransactionController::class , 'kasir'])->name('kasir');
    Route::get("/struk/{transactionId}" , [TransactionController::class , "printRecipt"]);

    Route::get("dashboard", function () {
        return view('fast-menu.kasir');
    })->name('dashboard');
    Route::get("waiters", function () {
        return view('fast-menu.kasir');
    })->name('waiters');
    Route::get("tables", function () {
        return view('fast-menu.kasir');
    })->name('tables');

    Route::middleware(['auth', RoleAdminMiddleware::class])->group(function () {
        Route::resource("transactions", TransactionController::class);
        Route::resource("menus", MenuController::class);
        Route::resource('users', UserController::class);
        Route::resource('tables', TableController::class);
        Route::resource('spendings', SpendingController::class);
    });

});

Route::get('login', [AuthController::class, 'index'])->name('login.get');

Route::post("login", [AuthController::class, 'loginPost'])->name('login.post');
