<?php

namespace Wasl\FPC\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'catalog.product.update.after'  => [
            'Wasl\FPC\Listeners\Product@afterUpdate',
        ],

        'catalog.product.delete.before' => [
            'Wasl\FPC\Listeners\Product@beforeDelete',
        ],

        'catalog.category.update.after' => [
            'Wasl\FPC\Listeners\Category@afterUpdate',
        ],

        'catalog.category.delete.before' => [
            'Wasl\FPC\Listeners\Category@beforeDelete',
        ],

        'customer.review.update.after' => [
            'Wasl\FPC\Listeners\Review@afterUpdate',
        ],

        'customer.review.delete.before' => [
            'Wasl\FPC\Listeners\Review@beforeDelete',
        ],

        'checkout.order.save.after'     => [
            'Wasl\FPC\Listeners\Order@afterCancelOrCreate',
        ],

        'sales.order.cancel.after'      => [
            'Wasl\FPC\Listeners\Order@afterCancelOrCreate',
        ],

        'sales.refund.save.after'       => [
            'Wasl\FPC\Listeners\Refund@afterCreate',
        ],

        'cms.page.update.after' => [
            'Wasl\FPC\Listeners\Page@afterUpdate',
        ],

        'cms.page.delete.before' => [
            'Wasl\FPC\Listeners\Page@beforeDelete',
        ],

        'theme_customization.create.after' => [
            'Wasl\FPC\Listeners\ThemeCustomization@afterCreate',
        ],

        'theme_customization.update.after' => [
            'Wasl\FPC\Listeners\ThemeCustomization@afterUpdate',
        ],

        'theme_customization.delete.before' => [
            'Wasl\FPC\Listeners\ThemeCustomization@beforeDelete',
        ],

        'core.channel.update.after' => [
            'Wasl\FPC\Listeners\Channel@afterUpdate',
        ],

        'core.configuration.save.after' => [
            'Wasl\FPC\Listeners\CoreConfig@afterUpdate',
        ],

        'marketing.search_seo.url_rewrites.update.after' => [
            'Wasl\FPC\Listeners\URLRewrite@afterUpdate',
        ],

        'marketing.search_seo.url_rewrites.delete.before' => [
            'Wasl\FPC\Listeners\URLRewrite@beforeDelete',
        ],
    ];
}
