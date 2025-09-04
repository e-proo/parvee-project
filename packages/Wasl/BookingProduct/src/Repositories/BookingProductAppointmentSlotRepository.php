<?php

namespace Wasl\BookingProduct\Repositories;

use Wasl\BookingProduct\Contracts\BookingProductAppointmentSlot;
use Wasl\Core\Eloquent\Repository;

class BookingProductAppointmentSlotRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return BookingProductAppointmentSlot::class;
    }
}
