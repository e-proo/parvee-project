<?php

return [

    /**
     * The path of the convention file.
     */
    'convention' => Wasl\Core\CoreConvention::class,

    /**
     * Example:
     *
     * VendorA\ModuleX\Providers\ModuleServiceProvider::class,
     * VendorB\ModuleY\Providers\ModuleServiceProvider::class,
     */
    'modules' => [
        \Wasl\Admin\Providers\ModuleServiceProvider::class,
        \Wasl\Attribute\Providers\ModuleServiceProvider::class,
        \Wasl\BookingProduct\Providers\ModuleServiceProvider::class,
        \Wasl\CMS\Providers\ModuleServiceProvider::class,
        \Wasl\CartRule\Providers\ModuleServiceProvider::class,
        \Wasl\CatalogRule\Providers\ModuleServiceProvider::class,
        \Wasl\Category\Providers\ModuleServiceProvider::class,
        \Wasl\Checkout\Providers\ModuleServiceProvider::class,
        \Wasl\Core\Providers\ModuleServiceProvider::class,
        \Wasl\Customer\Providers\ModuleServiceProvider::class,
        \Wasl\DataGrid\Providers\ModuleServiceProvider::class,
        \Wasl\DataTransfer\Providers\ModuleServiceProvider::class,
        \Wasl\GDPR\Providers\ModuleServiceProvider::class,
        \Wasl\Inventory\Providers\ModuleServiceProvider::class,
        \Wasl\Marketing\Providers\ModuleServiceProvider::class,
        \Wasl\Notification\Providers\ModuleServiceProvider::class,
        \Wasl\Payment\Providers\ModuleServiceProvider::class,
        \Wasl\Paypal\Providers\ModuleServiceProvider::class,
        \Wasl\Product\Providers\ModuleServiceProvider::class,
        \Wasl\Rule\Providers\ModuleServiceProvider::class,
        \Wasl\Sales\Providers\ModuleServiceProvider::class,
        \Wasl\Shipping\Providers\ModuleServiceProvider::class,
        \Wasl\Shop\Providers\ModuleServiceProvider::class,
        \Wasl\Sitemap\Providers\ModuleServiceProvider::class,
        \Wasl\SocialLogin\Providers\ModuleServiceProvider::class,
        \Wasl\Tax\Providers\ModuleServiceProvider::class,
        \Wasl\Theme\Providers\ModuleServiceProvider::class,
        \Wasl\User\Providers\ModuleServiceProvider::class,
    ],

];
