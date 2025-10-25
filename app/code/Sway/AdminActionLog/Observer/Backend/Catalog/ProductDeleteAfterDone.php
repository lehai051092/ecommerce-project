<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\AdminActionLog\Observer\Backend\Catalog;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Sway\AdminActionLog\Helper\Data;

class ProductDeleteAfterDone implements ObserverInterface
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
        $product = $observer->getData('product');
        $detail = $this->logHelper->getCurrentUsername() . ' đã xoá sản phẩm có SKU là ' . $product->getData('sku');
        $this->logHelper->createNewLog($detail);
    }
}
