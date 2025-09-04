<?php

use Wasl\Product\Facades\ProductImage;
use Wasl\Product\Facades\ProductVideo;
use Wasl\Product\Helpers\Toolbar;

if (! function_exists('product_image')) {
    /**
     * Product image helper.
     *
     * @return \Wasl\Product\ProductImage
     */
    function product_image()
    {
        return ProductImage::getFacadeRoot();
    }
}

if (! function_exists('product_video')) {
    /**
     * Product video helper.
     *
     * @return \Wasl\Product\ProductVideo
     */
    function product_video()
    {
        return ProductVideo::getFacadeRoot();
    }
}

if (! function_exists('product_toolbar')) {
    /**
     * Product tolbar helper.
     *
     * @return \Wasl\Product\Helpers\Toolbar
     */
    function product_toolbar()
    {
        return app()->make(Toolbar::class);
    }
}
