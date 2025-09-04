<?php

namespace Wasl\Product\Repositories;

class ProductImageRepository extends ProductMediaRepository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Wasl\Product\Contracts\ProductImage';
    }
}
