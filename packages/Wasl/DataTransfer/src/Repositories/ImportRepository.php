<?php

namespace Wasl\DataTransfer\Repositories;

use Wasl\Core\Eloquent\Repository;
use Wasl\DataTransfer\Contracts\Import;

class ImportRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Import::class;
    }
}
