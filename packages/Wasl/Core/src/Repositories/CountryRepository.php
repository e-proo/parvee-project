<?php

namespace Wasl\Core\Repositories;

use Wasl\Core\Eloquent\Repository;

class CountryRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Wasl\Core\Contracts\Country';
    }
}
