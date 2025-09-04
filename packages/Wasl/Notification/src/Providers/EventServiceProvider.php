<?php

namespace Wasl\Notification\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        Event::listen('checkout.order.save.after', 'Wasl\Notification\Listeners\Order@createOrder');

        Event::listen('sales.order.update-status.after', 'Wasl\Notification\Listeners\Order@updateOrder');
    }
}
