<?php

namespace Wasl\CatalogRule\Repositories;

use Wasl\Core\Eloquent\Repository;

class CatalogRuleProductPriceRepository extends Repository
{
    /**
     * Specify Model class name.
     */
    public function model(): string
    {
        return 'Wasl\CatalogRule\Contracts\CatalogRuleProductPrice';
    }
}
