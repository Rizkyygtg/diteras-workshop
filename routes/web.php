<?php

use App\Events\KonfirmasiPesananEvent;
use App\Events\TestBroadcast;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DapurController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GedungController;
use App\Http\Controllers\GrafikController;
use App\Http\Controllers\KonfirmasiPesananController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\ReportController;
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
    Route::middleware(['auth', RoleAdminMiddleware::class])->group(function () {
        Route::get("dashboard", [DashboardController::class, "index"])->name('dashboard');
        Route::resource("transactions", TransactionController::class);
        Route::post("transactions/export/pdf", [TransactionController::class, "exportPDF"])->name('transactions.export-pdf');
        Route::post("transactions/export/excel", [TransactionController::class, "exportEXCEL"])->name('transactions.export-excel');
        Route::resource("menus", MenuController::class);
        Route::resource('users', UserController::class);
        Route::resource('tables', TableController::class);
        Route::resource('spendings', SpendingController::class);
        Route::post("spendings/export/excel", [SpendingController::class, "exportExcel"])->name('spendings.export-excel');
        Route::post("spendings/export/pdf", [SpendingController::class, "exportPdf"])->name('spendings.export-pdf');

        Route::get("kasir", [TransactionController::class, 'kasir'])->name('kasir');
        Route::get("/struk/{transactionId}", [TransactionController::class, "printRecipt"])->name('receipt');
        Route::post("/transactions/remind", [TransactionController::class, "remind"])->name('remind');
        Route::get("/transactions/filter-date", [TransactionController::class, "filterByDate"])->name('filter-date');
        Route::get("/reports", [ReportController::class, "index"])->name('reports.index');

        Route::get('/grafik', [GrafikController::class, 'index'])->name('grafik.index');
        Route::post("/grafik", [GrafikController::class, "filterByDate"])->name('grafik.filter');
        Route::post('users/{user}/change-password', [UserController::class, 'changePassword'])->name('users.change-password');


        Route::post("/reports/filter-date", [ReportController::class, "filterByDate"])->name('reports.filter');

        Route::get('/dapur', [DapurController::class, 'index'])->name('dapur');
        Route::post('/dapur/delete', [DapurController::class, 'destroy'])->name('dapur.delete');
        Route::get('/peminjaman/dapur', [DapurController::class, 'index_penyewaan'])->name('dapur.penyewaan');
        Route::get('/dapur/{transaction}', [DapurController::class, 'detail'])->name('dapur.show');
        Route::post('/dapur/detail/proses', [DapurController::class, 'prosesMenu'])->name('dapur.proses.menu');
        Route::post('/dapur/proses', [DapurController::class, 'selesaikanPesanan'])->name('dapur.proses');

        Route::post('/dapur/proses/belum-bayar', [DapurController::class, 'selesaikanPesananBelumBayar'])->name('dapur.proses.belum_bayar');

        Route::prefix('nota')->group(function () {
            Route::get('/', [NotaController::class, 'index'])->name('nota.index');
            Route::post('/store', [NotaController::class, 'store'])->name('nota.store');
            Route::post('/update/{id}', [NotaController::class, 'update'])->name('nota.update');
            Route::delete('/delete/{id}', [NotaController::class, 'destroy'])->name('nota.destroy');
        });


        Route::get('/konfirmasi-pesanan', [KonfirmasiPesananController::class, 'index'])->name('konfirmasi-pesanan');
        Route::post('/konfirmasi-pesanan/proses', [KonfirmasiPesananController::class, 'proses'])->name('konfirmasi-pesanan.proses');

        Route::resource("raws", RawMaterialController::class);

        Route::get('/setting', [PengaturanController::class, 'index'])->name('setting');
        Route::post('/setting/update', [PengaturanController::class, 'update'])->name('setting.update');

        Route::prefix('gedung')->group(function () {
            Route::get('/', [GedungController::class, 'index'])->name('gedung.index');
            Route::get('/edit/{gedung}', [GedungController::class, 'edit'])->name('gedung.edit');
            Route::post('/create', [GedungController::class, 'store'])->name('gedung.store');
            Route::post('/update/{gedung}', [GedungController::class, 'update'])->name('gedung.update');
            Route::delete('/delete/{gedung}', [GedungController::class, 'destroy'])->name('gedung.destroy');
        });

        Route::prefix('peminjaman')->group(function () {
            Route::get('/', [PeminjamanController::class, 'index'])->name('peminjaman.index');
            Route::get('/add', [PeminjamanController::class, 'create'])->name('peminjaman.add');
            Route::post('/store', [PeminjamanController::class, 'store'])->name('peminjaman.store');

            Route::get('/{transaction}', [PeminjamanController::class, 'detail'])->name('peminjaman.show');
            Route::get('/pesanan/{transaction}', [PeminjamanController::class, 'pesanan'])->name('peminjaman.pesanan');

            Route::post('/proses', [PeminjamanController::class, 'proses'])->name('peminjaman.proses');
        });
    });
});

// Route::get('/tes-broadcast', function () {
//     $transaction = Transaction::with(['customer', 'gedung'])->where('status', 'menunggu')
//     ->with('detailTransaction.menu')
//     ->orderBy('created_at', 'desc')
//     ->get();

//     event(new KonfirmasiPesananEvent(json_encode($transaction)));
// });

Route::get('login', [AuthController::class, 'index'])->name('login.get');

Route::post("login", [AuthController::class, 'loginPost'])->name('login.post');
