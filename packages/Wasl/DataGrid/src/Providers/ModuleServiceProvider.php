<?php

namespace Wasl\DataGrid\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\DataGrid\Models\SavedFilter::class,
    ];
}
