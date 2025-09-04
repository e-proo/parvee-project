<?php

namespace Wasl\Customer\Repositories;

use Wasl\Core\Eloquent\Repository;
use Wasl\Customer\Contracts\CompareItem;

class CompareItemRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return CompareItem::class;
    }
}
