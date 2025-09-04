<?php

namespace Wasl\CatalogRule\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\CatalogRule\Models\CatalogRule::class,
        \Wasl\CatalogRule\Models\CatalogRuleProduct::class,
        \Wasl\CatalogRule\Models\CatalogRuleProductPrice::class,
    ];
}
