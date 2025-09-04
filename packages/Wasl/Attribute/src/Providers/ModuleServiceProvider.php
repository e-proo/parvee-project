<?php

namespace Wasl\Attribute\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\Attribute\Models\Attribute::class,
        \Wasl\Attribute\Models\AttributeFamily::class,
        \Wasl\Attribute\Models\AttributeGroup::class,
        \Wasl\Attribute\Models\AttributeOption::class,
        \Wasl\Attribute\Models\AttributeOptionTranslation::class,
        \Wasl\Attribute\Models\AttributeTranslation::class,
    ];
}
