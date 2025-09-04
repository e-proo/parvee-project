<?php

namespace Wasl\User\Repositories;

use Wasl\Core\Eloquent\Repository;

class RoleRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Wasl\User\Contracts\Role';
    }
}
