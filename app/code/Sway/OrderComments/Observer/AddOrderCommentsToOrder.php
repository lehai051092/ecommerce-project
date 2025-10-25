<?php

namespace Sway\OrderComments\Observer;

/**
 * Class Sway\OrderComments\Observer\AddOrderCommentsToOrder
 */
class AddOrderCommentsToOrder implements \Magento\Framework\Event\ObserverInterface
{
    /**
     * @param \Magento\Framework\Event\Observer $observer
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $order = $observer->getEvent()->getOrder();
        $quote = $observer->getEvent()->getQuote();
        $order->setData('sway_order_comments', $quote->getSwayOrderComments());
    }
}
