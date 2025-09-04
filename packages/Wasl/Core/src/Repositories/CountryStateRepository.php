<?php

namespace Wasl\Core\Repositories;

use Wasl\Core\Eloquent\Repository;

class CountryStateRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Wasl\Core\Contracts\CountryState';
    }
}
