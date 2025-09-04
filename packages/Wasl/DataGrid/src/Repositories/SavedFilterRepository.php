<?php

namespace Wasl\DataGrid\Repositories;

use Wasl\Core\Eloquent\Repository;
use Wasl\DataGrid\Contracts\SavedFilter;

class SavedFilterRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return SavedFilter::class;
    }
}
