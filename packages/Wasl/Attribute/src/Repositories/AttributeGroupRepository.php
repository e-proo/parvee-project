<?php

namespace Wasl\Attribute\Repositories;

use Wasl\Core\Eloquent\Repository;

class AttributeGroupRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Wasl\Attribute\Contracts\AttributeGroup';
    }
}
