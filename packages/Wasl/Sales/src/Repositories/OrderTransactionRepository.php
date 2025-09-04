<?php

namespace Wasl\Sales\Repositories;

use Wasl\Core\Eloquent\Repository;
use Wasl\Sales\Contracts\OrderTransaction;

class OrderTransactionRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return OrderTransaction::class;
    }
}
