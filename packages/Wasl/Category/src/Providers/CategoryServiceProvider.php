<?php

namespace Wasl\Category\Providers;

use Illuminate\Support\ServiceProvider;
use Wasl\Category\Models\CategoryProxy;
use Wasl\Category\Observers\CategoryObserver;

class CategoryServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        CategoryProxy::observe(CategoryObserver::class);
    }
}
