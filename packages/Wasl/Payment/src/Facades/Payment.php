<?php

namespace Wasl\Payment\Facades;

use Illuminate\Support\Facades\Facade;
use Wasl\Payment\Payment as BasePayment;

class Payment extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return BasePayment::class;
    }
}
