<?php

namespace Wasl\Product\Repositories;

class ProductVideoRepository extends ProductMediaRepository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Wasl\Product\Contracts\ProductVideo';
    }
}
