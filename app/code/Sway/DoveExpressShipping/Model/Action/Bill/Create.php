<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Action\Bill;

use Exception;
use Magento\Framework\Exception\LocalizedException;
use Magento\Sales\Api\Data\ShipmentInterface;
use Magento\Sales\Model\Order;
use Sway\DoveExpressShipping\Model\Action\Bill;
use Sway\Checkout\Const\OrderStatus as ConstOrderStatus;

class Create extends Bill
{

    /**
     * @throws LocalizedException
     * @throws Exception
     */
    public function execute()
    {
//        $orders = $this->doveExpressConfig->getOrderCollection()
//            ->addFieldToSelect('*')
//            ->addFieldToFilter(Order::STATE, Order::STATE_PROCESSING)
//            ->addFieldToFilter(Order::STATUS, Order::STATE_PROCESSING)
//            ->addFieldToFilter('order_approval_status', true)
//            ->addFieldToFilter('sway_dove_max_retry_times', ['lteq' => $this->doveExpressConfig->getCreateBillConfig()->getMaxRetryTimes()])
//            ->addFieldToFilter('ward_code', ['notnull' => true])
//            ->addFieldToFilter('ward_code', ['gt' => 0])
//            ->addFieldToFilter('is_created_ship', false)
//            ->addFieldToFilter('is_canceled_ship', false)
//            ->addFieldToFilter('is_refunded_ship', false)
//            ->addFieldToFilter('is_reviewed_ship', false)
//            ->addFieldToFilter('is_completed_ship', false)
//            ->addFieldToFilter('is_ship_manual', false)
//            ->setPageSize($this->doveExpressConfig->getCreateBillConfig()->getNumberOfExecutableObjects());
//
//        if ($orders->count() > 0) {
//            foreach ($orders as $order) {
//                /** @var Order $order */
//                if ($order && $order->hasInvoices()) {
//                    $billData = $this->billCreate->execute($order);
//
//                    if (count($billData) > 0 && $billData['body']) {
//                        $body = $billData['body'];
//                        $history = $this->historyFactory->create();
//
//                        $history->setData('order_id', $order->getEntityId());
//                        if ($body->status === 200) {
//                            $history->setData('status', $body->status);
//                            $history->setData('c_bill', $body->C_BILL);
//                            $history->setData('c_tienhangvat', $body->C_TIENHANGVAT);
//                            $history->setData('is_created_ship', true);
//
//                            $shipment = $this->createShipment($order);
//                            $carrierCode = substr($order->getShippingMethod(), 0, (strlen($order->getShippingMethod()) - 1) / 2);
//                            $this->addTrackingNumber($shipment->getIncrementId(), $carrierCode, $body->C_BILL);
//
//                            $order->setState(ConstOrderStatus::STATES_COMPLETE)->setStatus(ConstOrderStatus::STATUS_DELIVERING);
//                            $order->setData('is_created_ship', true)->save();
//
//                            $mkpOrder = $this->doveExpressConfig->getMkpOrderByOrderId($order->getEntityId());
//                            $mkpOrder?->setData('order_status', ConstOrderStatus::STATUS_DELIVERING)->save();
//                        } else {
//                            $history->setData('status', $body->status);
//                            $order->setData('sway_dove_max_retry_times', $order->getData('sway_dove_max_retry_times') + 1)->save();
//                        }
//                        $history->setData('message', $body->message);
//                        $history->setData('request_data', json_encode($billData['request']));
//                        $history->save();
//                    } else {
//                        $order->setData('sway_dove_max_retry_times', $order->getData('sway_dove_max_retry_times') + 1)->save();
//                    }
//                } else {
//                    $this->logger->error('Order not found!');
//                }
//            }
//        }
    }

    /**
     * @param Order $order
     * @return ShipmentInterface|null
     * @throws LocalizedException
     */
    private function createShipment(Order $order)
    {
        if (!($order->getCanShipPartially() || $order->canShip())) {
            $this->logger->error("Order " . $order->getIncrementId() . " cannot create shipments");
            return null;
        }

        $shipment = $this->convertOrder->toShipment($order);

        foreach ($order->getAllItems() as $orderItem) {
            if (!$orderItem->getQtyToShip() || $orderItem->getIsVirtual()) {
                continue;
            }
            // ship all qty can be shipped
            $qty = $orderItem->getQtyToShip();
            $shipmentItem = $this->convertOrder->itemToShipmentItem($orderItem)->setQty($qty);
            $shipment->addItem($shipmentItem);
        }

        $shipment->register();
        $shipment->getOrder()->setIsInProcess(true);

        try {
            $this->transaction->addObject($shipment)
                ->addObject($shipment->getOrder())
                ->save();

            $this->logger->info("Shipment has been created successfully!");
            return $shipment;
        } catch (Exception $e) {
            $this->logger->error("Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * @param $shipmentIncrementId
     * @param $carrierCode
     * @param $trackingNumber
     * @throws Exception
     */
    private function addTrackingNumber($shipmentIncrementId, $carrierCode, $trackingNumber)
    {
        $shipment = $this->shipment->loadByIncrementId($shipmentIncrementId);

        if ($shipment->getId()) {
            $trackingData = [
                'carrier_code' => $carrierCode,
                'title' => 'Dove Express',
                'number' => $trackingNumber,
            ];

            $track = $this->trackFactory->create();
            $track->addData($trackingData);

            $shipment->addTrack($track);
            $shipment->save();

            $this->logger->info($shipmentIncrementId . " Tracking number has been added to the shipment successfully!");
        } else {
            $this->logger->error($shipmentIncrementId . " Shipment not found!");
        }
    }
}
