<?php

namespace Sway\SplitOrder\Observer;

use Mirasvit\RewardsCheckout\Observer\ShowNotificationOnCheckoutSuccess as ObserverShowNotificationOnCheckoutSuccess;

class ShowNotificationOnCheckoutSuccess extends ObserverShowNotificationOnCheckoutSuccess
{
    /**
     * @param \Magento\Framework\Event\Observer $observer
     *
     * @return void
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        return;
    }
}
