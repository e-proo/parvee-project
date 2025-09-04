<?php

namespace Wasl\Customer\Repositories;

use Wasl\Core\Eloquent\Repository;
use Wasl\Customer\Contracts\CustomerAddress;

class CustomerAddressRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return CustomerAddress::class;
    }
}
