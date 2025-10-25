<?php

namespace Sway\Marketplace\Controller\Order;

use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\View\Result\Page;
use Webkul\Marketplace\Controller\Order;

class Complete extends Order
{
    /**
     * @return Page|Redirect|ResultInterface
     */
    public function execute()
    {
        $helper = $this->helper;
        $isPartner = $helper->isSeller();
        if ($isPartner != 1) {
            return $this->resultRedirectFactory->create()->setPath(
                'marketplace/account/becomeseller',
                ['_secure' => $this->getRequest()->isSecure()]
            );
        }
        if ($order = $this->_initOrder()) {
            $resultPage = $this->_resultPageFactory->create();
            if ($helper->getIsSeparatePanel()) {
                $resultPage->addHandle('marketplace_layout2_order_complete_shipment_create');
            }
            $resultPage->getConfig()->getTitle()->set(
                __('New Shipment for Order #%1', $order->getRealOrderId())
            );

            return $resultPage;
        } else {
            return $this->resultRedirectFactory->create()->setPath(
                '*/*/history',
                [
                    '_secure' => $this->getRequest()->isSecure(),
                ]
            );
        }

    }
}
