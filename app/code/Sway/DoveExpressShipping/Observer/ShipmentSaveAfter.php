<?php

namespace Sway\DoveExpressShipping\Observer;

use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Model\Order;
use Sway\Checkout\Const\OrderStatus as ConstOrderStatus;
use Sway\DoveExpressShipping\Helper\DoveExpressConfig;
use Sway\DoveExpressShipping\Model\ResourceModel\History\CollectionFactory as CollectionHistoryFactory;
use Sway\DoveExpressShipping\Model\Rest\Common\BillCancel;

class ShipmentSaveAfter implements ObserverInterface
{

    /**
     * @var CollectionHistoryFactory
     */
    private CollectionHistoryFactory $collectionHistoryFactory;
    /**
     * @var DoveExpressConfig
     */
    private DoveExpressConfig $doveExpressConfig;

    /**
     * @param CollectionHistoryFactory $collectionHistoryFactory
     * @param DoveExpressConfig $doveExpressConfig
     */
    public function __construct(
        CollectionHistoryFactory $collectionHistoryFactory,
        DoveExpressConfig $doveExpressConfig,
    )
    {
        $this->collectionHistoryFactory = $collectionHistoryFactory;
        $this->doveExpressConfig = $doveExpressConfig;
    }

    /**
     * @param Observer $observer
     * @return void
     * @throws \Exception
     */
    public function execute(Observer $observer)
    {
        $shipment = $observer->getEvent()->getShipment();
        /** @var \Magento\Sales\Model\Order $order */
        $order = $shipment->getOrder();

        $this->doveExpressConfig->handleSaveExpirePeriod($order);
        $mkpOrder = $this->doveExpressConfig->getMkpOrderByOrderId($order->getEntityId());
        $mkpOrder?->setData('order_status', ConstOrderStatus::STATUS_SUCCESSFUL_DELIVERY)->save();
        $order->save();
    }
}
