<?php

namespace Wasl\Shop\Listeners;

use Wasl\Sales\Contracts\Order as OrderContract;
use Wasl\Shop\Mail\Order\CanceledNotification;
use Wasl\Shop\Mail\Order\CommentedNotification;
use Wasl\Shop\Mail\Order\CreatedNotification;

class Order extends Base
{


    public function handle()
    {
        echo "<div class='bg-yellow-100 p-4 mb-4'>ملاحظة: هذه إضافة قبل الطلبات</div>";
    }

    public function name()
    {
        echo "<p class='bg-yellow-100 p-1'>اسم المنتج </p>";
    }

    /**
     * After order is created
     *
     * @return void
     */
    public function afterCreated(OrderContract $order)
    {
        try {
            if (! core()->getConfigData('emails.general.notifications.emails.general.notifications.new_order')) {
                return;
            }

            $this->prepareMail($order, new CreatedNotification($order));
        } catch (\Exception $e) {
            report($e);
        }
    }

    /**
     * Send cancel order mail.
     *
     * @param  \Wasl\Sales\Contracts\Order  $order
     * @return void
     */
    public function afterCanceled($order)
    {
        try {
            if (! core()->getConfigData('emails.general.notifications.emails.general.notifications.cancel_order')) {
                return;
            }

            $this->prepareMail($order, new CanceledNotification($order));
        } catch (\Exception $e) {
            report($e);
        }
    }

    /**
     * Send order comment mail.
     *
     * @param  \Wasl\Sales\Contracts\OrderComment  $comment
     * @return void
     */
    public function afterCommented($comment)
    {
        if (! $comment->customer_notified) {
            return;
        }

        try {
            /**
             * Email to customer.
             */
            $this->prepareMail($comment, new CommentedNotification($comment));
        } catch (\Exception $e) {
            report($e);
        }
    }
}
