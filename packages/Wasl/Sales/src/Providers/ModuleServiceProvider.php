<?php

namespace Wasl\Sales\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\Sales\Models\DownloadableLinkPurchased::class,
        \Wasl\Sales\Models\Invoice::class,
        \Wasl\Sales\Models\InvoiceItem::class,
        \Wasl\Sales\Models\Order::class,
        \Wasl\Sales\Models\OrderAddress::class,
        \Wasl\Sales\Models\OrderComment::class,
        \Wasl\Sales\Models\OrderItem::class,
        \Wasl\Sales\Models\OrderPayment::class,
        \Wasl\Sales\Models\OrderTransaction::class,
        \Wasl\Sales\Models\Refund::class,
        \Wasl\Sales\Models\RefundItem::class,
        \Wasl\Sales\Models\Shipment::class,
        \Wasl\Sales\Models\ShipmentItem::class,
    ];
}
