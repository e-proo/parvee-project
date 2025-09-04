<?php

namespace Wasl\Sales\Repositories;

use Wasl\Core\Eloquent\Repository;

class OrderCommentRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Wasl\Sales\Contracts\OrderComment';
    }
}
