<?php

namespace Wasl\Checkout\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\Checkout\Models\Cart::class,
        \Wasl\Checkout\Models\CartAddress::class,
        \Wasl\Checkout\Models\CartItem::class,
        \Wasl\Checkout\Models\CartPayment::class,
        \Wasl\Checkout\Models\CartShippingRate::class,
    ];
}
