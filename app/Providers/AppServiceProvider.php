<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }
    public function boot(): void
    {
        Paginator::useBootstrapFive(); // tombol halaman memakai gaya Bootstrap 5
        Carbon::setLocale('id'); // nama hari dan bulan dalam bahasa Indonesia
    }
}
