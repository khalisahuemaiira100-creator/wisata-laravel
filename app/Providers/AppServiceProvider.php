<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Paksa zona waktu aplikasi (default WIB) agar batas waktu bayar & tanggal kunjungan akurat.
        $zona = env('APP_TIMEZONE') ?: 'Asia/Jakarta';
        config(['app.timezone' => $zona]);
        date_default_timezone_set($zona);
    }
}
