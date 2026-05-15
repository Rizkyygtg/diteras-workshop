<?php
namespace App\Providers;

use App\Models\Transaction;
use App\Observers\TransactionObserver;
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
        Transaction::observe(TransactionObserver::class);

        try {
            $count_konfirmasi_pesanan = Transaction::where('status', 'menunggu')->count();
            $count_dapur = Transaction::where('status', 'diproses')
                            ->where('kategori', 'biasa')
                            ->count();

            View::share('count_konfirmasi_pesanan', $count_konfirmasi_pesanan);
            View::share('count_dapur', $count_dapur);
        } catch (\Throwable $th) {
            //
        }

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}