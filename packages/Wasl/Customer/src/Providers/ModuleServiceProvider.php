<?php

namespace Wasl\Customer\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\Customer\Models\CompareItem::class,
        \Wasl\Customer\Models\Customer::class,
        \Wasl\Customer\Models\CustomerAddress::class,
        \Wasl\Customer\Models\CustomerGroup::class,
        \Wasl\Customer\Models\CustomerNote::class,
        \Wasl\Customer\Models\Wishlist::class,
    ];
}
