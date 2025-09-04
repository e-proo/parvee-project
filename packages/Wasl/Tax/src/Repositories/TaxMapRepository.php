<?php

namespace Wasl\Tax\Repositories;

use Wasl\Core\Eloquent\Repository;

class TaxMapRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Wasl\Tax\Contracts\TaxMap';
    }
}
