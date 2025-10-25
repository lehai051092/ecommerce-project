<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\AdminActionLog\Observer\Backend\Mp;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Sway\AdminActionLog\Helper\Data;

class DisapproveProduct implements ObserverInterface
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
    public function execute(Observer $observer) {
        $mageProduct = $observer->getData('product');
        $seller = $observer->getData('seller');
        $product = $this->logHelper->getProductById($mageProduct->getData('mageproduct_id'));

        if ($product) {
            $sellerInfo = $seller->getData('firstname') . ' ' . $seller->getData('lastname') . ' - email: ' . $seller->getData('email');
            $detail = $this->logHelper->getCurrentUsername() . ' đã không chấp nhận sản phẩm ' . $product->getData('name') . ' của người bán ' . $sellerInfo;
            $this->logHelper->createNewLog($detail);
        }
    }
}
