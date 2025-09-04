<?php

namespace Wasl\BookingProduct\Repositories;

use Wasl\BookingProduct\Contracts\BookingProductDefaultSlot;
use Wasl\Core\Eloquent\Repository;

class BookingProductDefaultSlotRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return BookingProductDefaultSlot::class;
    }
}
