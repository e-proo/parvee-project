<?php

namespace Wasl\Marketing\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\Marketing\Models\Campaign::class,
        \Wasl\Marketing\Models\Event::class,
        \Wasl\Marketing\Models\SearchSynonym::class,
        \Wasl\Marketing\Models\SearchTerm::class,
        \Wasl\Marketing\Models\Template::class,
        \Wasl\Marketing\Models\URLRewrite::class,
    ];
}
