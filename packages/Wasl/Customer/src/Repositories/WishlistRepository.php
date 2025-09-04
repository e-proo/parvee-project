<?php

namespace Wasl\Customer\Repositories;

use Wasl\Core\Eloquent\Repository;
use Wasl\Customer\Contracts\Wishlist;

class WishlistRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Wishlist::class;
    }
}
