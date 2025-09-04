<?php

namespace Wasl\CartRule\Repositories;

use Wasl\Core\Eloquent\Repository;

class CartRuleCustomerRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Wasl\CartRule\Contracts\CartRuleCustomer';
    }
}
