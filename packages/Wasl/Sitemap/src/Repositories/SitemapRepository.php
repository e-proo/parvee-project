<?php

namespace Wasl\Sitemap\Repositories;

use Wasl\Core\Eloquent\Repository;
use Wasl\Sitemap\Contracts\Sitemap;

class SitemapRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Sitemap::class;
    }
}
