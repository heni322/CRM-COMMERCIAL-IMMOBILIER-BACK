<?php

namespace App\Providers;

use App\Models\DClient;
use App\Models\DDocument;
use App\Models\DImage;
use App\Models\DProject;
use App\Models\DProperty;
use App\Models\User;
use App\Observers\DClientObserver;
use App\Observers\DDocumentObserver;
use App\Observers\DImageObserver;
use App\Observers\DProjectObserver;
use App\Observers\DPropertyObserver;
use App\Observers\UserObserver;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Schema::defaultStringLength(191);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        DClient::observe(DClientObserver::class);
        DDocument::observe(DDocumentObserver::class);
        DImage::observe(DImageObserver::class);
        DProject::observe(DProjectObserver::class);
        DProperty::observe(DPropertyObserver::class);
        User::observe(UserObserver::class);
    }
}
