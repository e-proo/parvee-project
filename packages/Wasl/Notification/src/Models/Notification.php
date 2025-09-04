<?php

namespace Wasl\Notification\Models;

use Illuminate\Database\Eloquent\Model;
use Wasl\Notification\Contracts\Notification as NotificationContract;
use Wasl\Sales\Models\OrderProxy;

class Notification extends Model implements NotificationContract
{
    protected $fillable = [
        'type',
        'read',
        'order_id',
    ];

    /**
     * Get Order Details.
     */
    public function order()
    {
        return $this->belongsTo(OrderProxy::modelClass());
    }
}
