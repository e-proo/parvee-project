<?php

namespace Wasl\Checkout\Repositories;

use Wasl\Core\Eloquent\Repository;

class CartAddressRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Wasl\Checkout\Contracts\CartAddress';
    }
}
