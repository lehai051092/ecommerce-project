<?php
declare(strict_types=1);

namespace Sway\OrderNumber\Observer;

/**
 * Class Sway\OrderNumber\Observer\ChangeOrderIncrementId
 */
class ChangeOrderIncrementId implements \Magento\Framework\Event\ObserverInterface
{
    /**
     * @var \Sway\Marketplace\Helper\Data
     */
    private $helper;

    /**
     * @param \Sway\Marketplace\Helper\Data $helper
     */
    public function __construct(
        \Sway\Marketplace\Helper\Data $helper
    ) {
        $this->helper = $helper;
    }

    /**
     * @param \Magento\Framework\Event\Observer $observer
     * @return void
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        /** @var \Magento\Sales\Model\Order $order */
        $order = $observer->getEvent()->getOrder();
        $agencyId = $order->getAgencyId();
        $sellerId = $order->getShopSellerId();
        $agencyCodeModify = $agencyId ? $this->helper->getAgencyCode($agencyId) : 0;
        $agencyCode = is_string($agencyCodeModify) ? $agencyCodeModify : "SW";
        $newIncrementId = sprintf('%s-%s-%s', $agencyCode, $sellerId, $order->getIncrementId());
        $order->setIncrementId($newIncrementId);
    }
}
