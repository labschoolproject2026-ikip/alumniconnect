<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pakai custom pagination view untuk semua $model->links()
        Paginator::defaultView('vendor.pagination.custom');

        // Throttle untuk register: 5 percobaan / menit per IP+email (cegah spam double submit)
        RateLimiter::for('register', function (Request $request) {
            $email = strtolower((string) $request->input('email', ''));
            return Limit::perMinute(5)->by($request->ip().'|'.$email)->response(function () {
                return back()
                    ->withErrors(['email' => 'Terlalu banyak percobaan. Silakan tunggu sebentar sebelum mencoba lagi.'])
                    ->withInput();
            });
        });
    }
}
