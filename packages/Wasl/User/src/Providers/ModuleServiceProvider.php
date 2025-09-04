<?php

namespace Wasl\User\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\User\Models\Admin::class,
        \Wasl\User\Models\Role::class,
    ];
}
