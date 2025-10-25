<?php

namespace Sway\SplitOrder\Plugin;

use Magento\Framework\Webapi\Rest\Request;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Quote\Api\CartManagementInterface;

class AfterPlaceOrder
{
    protected $customerSession;

    public function __construct(
        \Magento\Customer\Model\Session $customerSession
    ) {
        $this->customerSession = $customerSession;
    }

    public function afterPlaceOrder(
        CartManagementInterface $subject,
                                $orderId
    ) {
        if ($this->customerSession->isLoggedIn()) {
            $this->customerSession->logout();
        }

        return $orderId;
    }
}
