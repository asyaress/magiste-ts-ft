<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        \Illuminate\Pagination\Paginator::useBootstrapFour();

        // Pengaturan situs (kontak, sosial, tentang, visi-misi, alur, footer) tersedia sebagai $site di tampilan publik.
        View::composer(['layouts.app', 'partials.*', 'pages.*'], function ($view) {
            static $site = null;
            $view->with('site', $site ??= SiteSetting::all_groups());
        });
    }
}
