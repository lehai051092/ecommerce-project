<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\AdminActionLog\Observer\Backend\Sales;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Sway\AdminActionLog\Helper\Data;

class OrderCreditmemoSaveAfter implements ObserverInterface
{

    /**
     * @var Data
     */
    private $logHelper;

    /**
     * @param Data $logHelper
     */
    public function __construct(
        Data $logHelper
    ) {
        $this->logHelper = $logHelper;
    }

    /**
     * Execute observer
     *
     * @param Observer $observer
     * @return void
     * @throws LocalizedException
     */
    public function execute(Observer $observer)
    {
        $creditmemo = $observer->getData('creditmemo');
        $order = $creditmemo->getOrder();
        $sellerId = $this->logHelper->getSellerByOrderId($order->getId())->getData('seller_id');
        $seller = $this->logHelper->getMarketplaceHelper()->getSellerDataBySellerId($sellerId)->getLastItem();
        $sellerInfo = $seller->getData('firstname') . ' ' . $seller->getData('lastname') . ' - email: ' . $seller->getData('email');
        $detail = $this->logHelper->getCurrentUsername() . ' đã tạo hoá đơn hoàn cho đơn đặt hàng ' . $order->getData('increment_id') . ' của người bán ' . $sellerInfo;
        $this->logHelper->createNewLog($detail);
    }
}
