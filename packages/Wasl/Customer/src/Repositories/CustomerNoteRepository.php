<?php

namespace Wasl\Customer\Repositories;

use Wasl\Core\Eloquent\Repository;

class CustomerNoteRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Wasl\Customer\Contracts\CustomerNote';
    }
}
