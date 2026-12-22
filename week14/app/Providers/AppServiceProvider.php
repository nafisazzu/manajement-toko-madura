<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // HTTPS konsisten di production: semua URL (canonical, sitemap, asset) memakai https://.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
