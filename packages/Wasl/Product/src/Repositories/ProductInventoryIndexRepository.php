<?php

namespace Wasl\Product\Repositories;

use Wasl\Core\Eloquent\Repository;

class ProductInventoryIndexRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Wasl\Product\Contracts\ProductInventoryIndex';
    }
}
