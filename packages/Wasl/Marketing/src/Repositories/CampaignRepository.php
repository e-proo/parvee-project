<?php

namespace Wasl\Marketing\Repositories;

use Wasl\Core\Eloquent\Repository;

class CampaignRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Wasl\Marketing\Contracts\Campaign';
    }
}
