<?php

namespace Wasl\CMS\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\CMS\Models\Page::class,
        \Wasl\CMS\Models\PageTranslation::class,
    ];
}
