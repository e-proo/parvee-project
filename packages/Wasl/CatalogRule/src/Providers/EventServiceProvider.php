<?php

namespace Wasl\CatalogRule\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'promotions.catalog_rule.create.after'  => [
            'Wasl\CatalogRule\Listeners\CatalogRule@afterUpdateCreate',
        ],

        'promotions.catalog_rule.update.after'  => [
            'Wasl\CatalogRule\Listeners\CatalogRule@afterUpdateCreate',
        ],

        'promotions.catalog_rule.update.before'  => [
            'Wasl\CatalogRule\Listeners\CatalogRule@beforeUpdate',
        ],

        'promotions.catalog_rule.delete.before'  => [
            'Wasl\CatalogRule\Listeners\CatalogRule@beforeDelete',
        ],

        'catalog.product.update.after'  => [
            'Wasl\CatalogRule\Listeners\Product@afterUpdate',
        ],
    ];
}
