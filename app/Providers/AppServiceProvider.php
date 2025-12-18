<?php

namespace App\Providers;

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
    // <--- Nhớ thêm dòng này ở trên cùng

public function boot(): void
{
    if($this->app->environment('production')) {
        URL::forceScheme('https');
    }
}
}
