<?php

namespace Wasl\BookingProduct\Repositories;

use Wasl\BookingProduct\Contracts\BookingProductTableSlot;
use Wasl\Core\Eloquent\Repository;

class BookingProductTableSlotRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return BookingProductTableSlot::class;
    }
}
