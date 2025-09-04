<?php

namespace Wasl\Tax\Repositories;

use Wasl\Core\Eloquent\Repository;

class TaxRateRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Wasl\Tax\Contracts\TaxRate';
    }
}
