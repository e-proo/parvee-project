<?php

namespace Wasl\Core\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Wasl\Theme\ViewRenderEventManager;

class CoreServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        include __DIR__.'/../Http/helpers.php';

        $this->registerCommands();

        $this->registerOverrides();
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'core');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'core');

        Event::listen('bagisto.shop.layout.body.after', static function (ViewRenderEventManager $viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('core::blade.tracer.style');
        });

        Event::listen('bagisto.admin.layout.head', static function (ViewRenderEventManager $viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('core::blade.tracer.style');
        });

        $this->callAfterResolving(Schedule::class, function (Schedule $schedule) {
            $schedule->command('invoice:cron')->dailyAt('3:00');
        });

        $this->app->register(EventServiceProvider::class);
        $this->app->register(ImageServiceProvider::class);
        $this->app->register(VisitorServiceProvider::class);
    }

    /**
     * Register the console commands of this package.
     */
    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                \Wasl\Core\Console\Commands\BagistoVersion::class,
                \Wasl\Core\Console\Commands\ExchangeRateUpdate::class,
                \Wasl\Core\Console\Commands\InvoiceOverdueCron::class,
            ]);
        }
    }

    /**
     * Register the overrides.
     */
    protected function registerOverrides(): void
    {
        $this->app->extend(
            \Illuminate\Foundation\Console\UpCommand::class,
            fn () => new \Wasl\Core\Console\Commands\UpCommand
        );

        $this->app->extend(
            \Illuminate\Foundation\Console\DownCommand::class,
            fn () => new \Wasl\Core\Console\Commands\DownCommand
        );

        $this->app->bind(
            \Illuminate\Contracts\Debug\ExceptionHandler::class,
            \Wasl\Core\Exceptions\Handler::class
        );

        $this->app->bind(
            \Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance::class,
            fn ($app) => new \Wasl\Core\Http\Middleware\PreventRequestsDuringMaintenance($app)
        );

        $this->app->singleton(
            \Elastic\Elasticsearch\Client::class,
            fn () => \Wasl\Core\Facades\ElasticSearch::getFacadeApplication()->connection()
        );

        $this->app->singleton(
            'blade.compiler',
            fn ($app) => new \Wasl\Core\View\Compilers\BladeCompiler($app['files'], $app['config']['view.compiled'])
        );
    }
}
