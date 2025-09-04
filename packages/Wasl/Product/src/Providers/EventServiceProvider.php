<?php

namespace Wasl\Product\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'catalog.product.create.after'  => [
            'Wasl\Product\Listeners\Product@afterCreate',
        ],
        'catalog.product.update.after'  => [
            'Wasl\Product\Listeners\Product@afterUpdate',
        ],
        'catalog.product.delete.before' => [
            'Wasl\Product\Listeners\Product@beforeDelete',
        ],
        'checkout.order.save.after'     => [
            'Wasl\Product\Listeners\Order@afterCancelOrCreate',
        ],
        'sales.order.cancel.after'      => [
            'Wasl\Product\Listeners\Order@afterCancelOrCreate',
        ],
        'sales.refund.save.after'       => [
            'Wasl\Product\Listeners\Refund@afterCreate',
        ],
    ];
}
