<?php

namespace Wasl\BookingProduct\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\BookingProduct\Models\BookingProduct::class,
        \Wasl\BookingProduct\Models\BookingProductDefaultSlot::class,
        \Wasl\BookingProduct\Models\BookingProductAppointmentSlot::class,
        \Wasl\BookingProduct\Models\BookingProductEventTicket::class,
        \Wasl\BookingProduct\Models\BookingProductEventTicketTranslation::class,
        \Wasl\BookingProduct\Models\BookingProductRentalSlot::class,
        \Wasl\BookingProduct\Models\BookingProductTableSlot::class,
        \Wasl\BookingProduct\Models\Booking::class,
    ];
}
