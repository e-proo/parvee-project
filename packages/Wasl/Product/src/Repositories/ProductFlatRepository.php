<?php

namespace Wasl\Product\Repositories;

use Wasl\Core\Eloquent\Repository;

class ProductFlatRepository extends Repository
{
    /**
     * Specify model.
     */
    public function model(): string
    {
        return 'Wasl\Product\Contracts\ProductFlat';
    }
}
