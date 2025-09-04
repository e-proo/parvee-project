<?php

namespace Wasl\BookingProduct\Repositories;

use Wasl\BookingProduct\Contracts\BookingProductRentalSlot;
use Wasl\Core\Eloquent\Repository;

class BookingProductRentalSlotRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return BookingProductRentalSlot::class;
    }
}
