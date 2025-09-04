<?php

namespace Wasl\Core\Repositories;

use Wasl\Core\Eloquent\Repository;

class VisitRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Wasl\Core\Contracts\Visit';
    }
}
