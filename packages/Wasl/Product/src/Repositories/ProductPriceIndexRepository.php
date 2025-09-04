<?php

namespace Wasl\Product\Repositories;

use Wasl\Core\Eloquent\Repository;

class ProductPriceIndexRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Wasl\Product\Contracts\ProductPriceIndex';
    }
}
