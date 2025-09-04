<?php

namespace Wasl\Attribute\Repositories;

use Wasl\Core\Eloquent\Repository;

class AttributeOptionTranslationRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Wasl\Attribute\Contracts\AttributeOptionTranslation';
    }
}
