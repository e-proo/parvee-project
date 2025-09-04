<?php

namespace Wasl\User\Facades;

use Illuminate\Support\Facades\Facade;
use Wasl\User\Bouncer as BaseBouncer;

class Bouncer extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return BaseBouncer::class;
    }
}
