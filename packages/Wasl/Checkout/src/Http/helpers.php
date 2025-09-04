<?php

use Wasl\Checkout\Facades\Cart;

if (! function_exists('cart')) {
    /**
     * Cart helper.
     *
     * @return \Wasl\Checkout\Cart
     */
    function cart()
    {
        return Cart::getFacadeRoot();
    }
}
