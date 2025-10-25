<?php
declare(strict_types=1);

namespace Sway\OrderNumber\Observer;

use Magento\SalesSequence\Model\Manager;
use Sway\Marketplace\Helper\Data;

/**
 * Class Sway\OrderNumber\Observer\ChangeOrderIncrementId
 */
class ChangeInvoiceIncrementId implements \Magento\Framework\Event\ObserverInterface
{
    /**
     * @var \Sway\Marketplace\Helper\Data
     */
    private $helper;

    /**
     * @var \Magento\SalesSequence\Model\Manager
     */
    private $sequenceManager;

    /**
     * @param Data $helper
     * @param Manager $sequenceManager
     */
    public function __construct(
        \Sway\Marketplace\Helper\Data $helper,
        \Magento\SalesSequence\Model\Manager $sequenceManager
    ) {
        $this->helper = $helper;
        $this->sequenceManager = $sequenceManager;
    }

    /**
     * @param \Magento\Framework\Event\Observer $observer
     * @return void
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {

        /** @var \Magento\Sales\Model\Order\Invoice $invoice */
        /** @var \Magento\Sales\Model\Order $order */
        $invoice = $observer->getEvent()->getInvoice();
        if ($invoice && !$invoice->getIncrementId()) {
            $store = $invoice->getStore();
            $storeId = $store->getId();
            if ($storeId === null) {
                $storeId = $store->getGroup()->getDefaultStoreId();
            }
            $order = $invoice->getOrder();
            $agencyId = $order->getAgencyId();
            $sellerId = $order->getShopSellerId();
            $agencyCodeModify = $agencyId ? $this->helper->getAgencyCode($agencyId) : 0;
            $agencyCode = is_string($agencyCodeModify) ? $agencyCodeModify : "SW";
            $incrementId = $this->sequenceManager->getSequence(
                $invoice->getEntityType(),
                $storeId
            )->getNextValue();
            $incrementId = sprintf('%s-%s-%s', $agencyCode, $sellerId, $incrementId);
            $invoice->setIncrementId($incrementId);
        }
    }
}
