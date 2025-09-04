<?php

namespace Wasl\Category\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\Category\Models\Category::class,
        \Wasl\Category\Models\CategoryTranslation::class,
    ];
}
