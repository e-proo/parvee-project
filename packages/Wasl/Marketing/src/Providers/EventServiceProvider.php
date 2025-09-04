<?php

namespace Wasl\Marketing\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        /**
         * Product Events
         */
        'catalog.product.update.before'  => [
            'Wasl\Marketing\Listeners\Product@beforeUpdate',
        ],

        'catalog.product.delete.before' => [
            'Wasl\Marketing\Listeners\Product@beforeDelete',
        ],

        /**
         * Category Events
         */
        'catalog.category.create.after' => [
            'Wasl\Marketing\Listeners\Category@afterCreate',
        ],

        'catalog.category.update.before' => [
            'Wasl\Marketing\Listeners\Category@beforeUpdate',
        ],

        'catalog.category.delete.before' => [
            'Wasl\Marketing\Listeners\Category@beforeDelete',
        ],

        /**
         * CMS Page Events
         */
        'cms.page.create.after' => [
            'Wasl\Marketing\Listeners\Page@afterCreate',
        ],

        'cms.page.update.before' => [
            'Wasl\Marketing\Listeners\Page@beforeUpdate',
        ],

        'cms.page.delete.before' => [
            'Wasl\Marketing\Listeners\Page@beforeDelete',
        ],
    ];
}
