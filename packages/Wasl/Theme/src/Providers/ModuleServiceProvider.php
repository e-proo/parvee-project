<?php

namespace Wasl\Theme\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Define the models
     *
     * @var array
     */
    protected $models = [
        \Wasl\Theme\Models\ThemeCustomization::class,
        \Wasl\Theme\Models\ThemeCustomizationTranslation::class,
    ];
}
