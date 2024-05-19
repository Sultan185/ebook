<?php

namespace App\Providers;

use App\Models\Page;
use Illuminate\Support\ServiceProvider;

class PageServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register()
    {


    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $pages =Page::all();
        view()->share('pages', $pages);
    }
}
