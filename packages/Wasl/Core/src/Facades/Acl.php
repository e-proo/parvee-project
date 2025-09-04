<?php

namespace Wasl\Core\Facades;

use Illuminate\Support\Facades\Facade;
use Wasl\Core\Acl as BaseAcl;

class Acl extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return BaseAcl::class;
    }
}
