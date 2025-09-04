<?php

namespace Wasl\Tax\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\Tax\Models\TaxCategory::class,
        \Wasl\Tax\Models\TaxMap::class,
        \Wasl\Tax\Models\TaxRate::class,
    ];
}
