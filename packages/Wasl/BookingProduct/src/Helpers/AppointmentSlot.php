<?php

namespace Wasl\BookingProduct\Helpers;

class AppointmentSlot extends Booking
{
    /**
     * @param  \Wasl\BookingProduct\Contracts\BookingProduct  $bookingProduct
     */
    public function haveSufficientQuantity(int $qty, $bookingProduct): bool
    {
        return true;
    }
}
