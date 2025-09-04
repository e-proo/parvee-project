<?php

namespace Wasl\DataTransfer\Repositories;

use Wasl\Core\Eloquent\Repository;
use Wasl\DataTransfer\Contracts\ImportBatch;

class ImportBatchRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return ImportBatch::class;
    }
}
