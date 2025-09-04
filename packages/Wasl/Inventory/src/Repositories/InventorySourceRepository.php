<?php

namespace Wasl\Inventory\Repositories;

use Wasl\Core\Eloquent\Repository;

class InventorySourceRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Wasl\Inventory\Contracts\InventorySource';
    }
}
