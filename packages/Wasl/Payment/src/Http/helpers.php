<?php

use Wasl\Payment\Facades\Payment;

if (! function_exists('payment')) {
    /**
     * Payment helper.
     *
     * @return \Wasl\Payment\Payment
     */
    function payment()
    {
        return Payment::getFacadeRoot();
    }
}
