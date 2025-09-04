<?php

namespace Wasl\Customer\Facades;

use Illuminate\Support\Facades\Facade;
use Wasl\Customer\Captcha as BaseCaptcha;

class Captcha extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return BaseCaptcha::class;
    }
}
