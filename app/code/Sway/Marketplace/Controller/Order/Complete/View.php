<?php

namespace Sway\Marketplace\Controller\Order\Complete;

use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\View\Result\Page;
use Webkul\Marketplace\Controller\Order;

class View extends Order
{
    /**
     * Marketplace Order Shipment View Controller
     *
     * @return Redirect|Page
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
        if ($shipment = $this->_initShipment()) {
            $resultPage = $this->_resultPageFactory->create();
            if ($helper->getIsSeparatePanel()) {
                $resultPage->addHandle('marketplace_layout2_order_complete_shipment_view');
            }
            $resultPage->getConfig()->getTitle()->set(
                __('Order #%1', $shipment->getOrder()->getRealOrderId())
            );
            return $resultPage;
        } else {
            return $this->resultRedirectFactory->create()->setPath(
                '*/order/history',
                [
                    '_secure'=>$this->getRequest()->isSecure()
                ]
            );
        }
    }
}
