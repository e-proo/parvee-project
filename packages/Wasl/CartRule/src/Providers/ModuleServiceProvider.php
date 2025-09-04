<?php

namespace Wasl\CartRule\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\CartRule\Models\CartRule::class,
        \Wasl\CartRule\Models\CartRuleCoupon::class,
        \Wasl\CartRule\Models\CartRuleCouponUsage::class,
        \Wasl\CartRule\Models\CartRuleCustomer::class,
        \Wasl\CartRule\Models\CartRuleTranslation::class,
    ];
}
