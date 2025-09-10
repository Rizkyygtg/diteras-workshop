<?php

namespace App\Providers;

use App\Models\Transaction;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            $count_konfirmasi_pesanan = Transaction::where('status', 'menunggu')->count();
            $count_dapur = Transaction::where('status', 'diproses')->where('kategori', 'biasa')->count();
            // Ambil data dari database
            View::share('count_konfirmasi_pesanan', $count_konfirmasi_pesanan);
            View::share('count_dapur', $count_dapur);
        } catch (\Throwable $th) {
            //throw $th;
        }

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
