<?php

namespace Wasl\SocialLogin\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\SocialLogin\Models\CustomerSocialAccount::class,
    ];
}
