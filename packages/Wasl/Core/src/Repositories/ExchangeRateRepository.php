<?php

namespace Wasl\Core\Repositories;

use Wasl\Core\Eloquent\Repository;

class ExchangeRateRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Wasl\Core\Contracts\CurrencyExchangeRate';
    }
}
