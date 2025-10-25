<?php

namespace Sway\Checkout\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Sway\Checkout\Const\OrderStatus as ConstOrderStatus;

class ChangeOrderStatus implements ObserverInterface
{
    /**
     * Observer for sales_order_invoice_pay
     *
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        $invoice = $observer->getEvent()->getInvoice();
        $order = $invoice->getOrder();
        $order->setStatus(ConstOrderStatus::STATUS_NEED_CONFIRM);
        $order->setState(ConstOrderStatus::STATES_PROCESSING);
        $order->save();
    }
}
