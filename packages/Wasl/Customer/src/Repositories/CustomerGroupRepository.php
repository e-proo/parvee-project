<?php

namespace Wasl\Customer\Repositories;

use Wasl\Core\Eloquent\Repository;

class CustomerGroupRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Wasl\Customer\Contracts\CustomerGroup';
    }
}
