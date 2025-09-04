<?php

namespace Wasl\Marketing\Repositories;

use Wasl\Core\Eloquent\Repository;

class EventRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Wasl\Marketing\Contracts\Event';
    }
}
