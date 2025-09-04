<?php

namespace Wasl\DataTransfer\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\DataTransfer\Models\Import::class,
        \Wasl\DataTransfer\Models\ImportBatch::class,
    ];
}
