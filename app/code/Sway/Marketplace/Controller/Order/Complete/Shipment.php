<?php

namespace Sway\Marketplace\Controller\Order\Complete;

use Magento\Framework\Exception\LocalizedException;
use Magento\Sales\Api\Data\ShipmentInterface;
use Sway\Checkout\Const\OrderStatus as ConstOrderStatus;
use Webkul\Marketplace\Controller\Order;

class Shipment extends Order
{

    /**
     * @param $order
     * @param $items
     * @param $trackingData
     * @return false|ShipmentInterface
     * @throws LocalizedException
     */
    protected function _prepareShipment($order, $items, $trackingData)
    {
        $shipment = $this->_shipmentFactory->create(
            $order,
            $items,
            $trackingData
        );

        if (!$shipment->getTotalQty()) {
            return false;
        }

        return $shipment->register();
    }

    /**
     * Create shipmentData
     *
     * @return \Magento\Framework\Controller\Result\Redirect
     * @throws \Exception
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
            $this->doShipmentExecution($order);


            return $this->resultRedirectFactory->create()->setPath(
                'marketplace/order/view',
                [
                    'id' => $order->getEntityId(),
                    '_secure' => $this->getRequest()->isSecure(),
                ]
            );
        } else {
            return $this->resultRedirectFactory->create()->setPath(
                '*/*/history',
                ['_secure' => $this->getRequest()->isSecure()]
            );
        }
    }

    /**
     * @param $order
     * @return void
     */
    protected function doShipmentExecution($order)
    {
        try {
            $sellerId = $this->_customerSession->getCustomerId();
            $orderId = $order->getId();
            $marketplaceOrder = $this->orderHelper->getOrderinfo($orderId);
            $trackingId = '';
            $carrier = '';
            $trackingData = [];
            $paramData = $this->getRequest()->getParams();
            if (!empty($paramData['tracking_id'])) {
                $trackingId = $paramData['tracking_id'];
                $trackingData[1]['number'] = $trackingId;
                $trackingData[1]['carrier_code'] = 'custom';
            }
            if (!empty($paramData['carrier'])) {
                $carrier = $paramData['carrier'];
                $trackingData[1]['title'] = $carrier;
            }
            $shippingLabel = '';
            if (!empty($paramData['api_shipment'])) {
                $packageDetails = [];
                if (!empty($paramData['package'])) {
                    $packageDetails = json_decode($paramData['package']);
                }
                $this->_eventManager->dispatch(
                    'generate_api_shipment',
                    [
                        'api_shipment' => $paramData['api_shipment'],
                        'order_id' => $orderId,
                        'package_details' => $packageDetails
                    ]
                );
                $shipmentData = $this->_customerSession->getData('shipment_data');
                $trackingId = '';
                if (!empty($shipmentData['tracking_number'])) {
                    $trackingId = $shipmentData['tracking_number'];
                }
                if (!empty($shipmentData['shipping_label'])) {
                    $shippingLabel = $shipmentData['shipping_label'];
                }
                $trackingData[1]['number'] = $trackingId;
                if (array_key_exists('carrier_code', $shipmentData)) {
                    $trackingData[1]['carrier_code'] = $shipmentData['carrier_code'];
                } else {
                    $trackingData[1]['carrier_code'] = 'custom';
                }
                $this->_customerSession->unsetData('shipment_data');
            }

            if (empty($paramData['api_shipment']) || $trackingId != '') {
                if ($order->canUnhold()) {
                    $this->messageManager->addError(
                        __('Can not create shipment as order is in HOLD state')
                    );
                } else {
                    $this->processShipment(
                        $orderId,
                        $sellerId,
                        $trackingId,
                        $carrier,
                        $order,
                        $trackingData,
                        $shippingLabel
                    );
                }
            }
        } catch (LocalizedException $e) {
            $this->helper->logDataInLogger(
                "Controller_Order_Shipment LocalizedException doShipmentExecution : " . $e->getMessage()
            );
            $this->messageManager->addError($e->getMessage());
        } catch (\Exception $e) {
            $this->helper->logDataInLogger(
                "Controller_Order_Shipment doShipmentExecution : " . $e->getMessage()
            );
            $this->messageManager->addError(
                __('We can\'t save the shipment right now.')
            );
            $this->messageManager->addError($e->getMessage());
        }
    }

    /**
     * Process Shipment Data.
     *
     * @param int $orderId
     * @param int $sellerId
     * @param int $trackingId
     * @param string $carrier
     * @param \Magento\Sales\Model\Order $order
     * @param array $trackingData
     * @param string $shippingLabel
     * @return array
     * @throws \Exception
     */
    private function processShipment(
        $orderId,
        $sellerId,
        $trackingId,
        $carrier,
        $order,
        $trackingData,
        $shippingLabel
    )
    {
        $data = $this->getRequest()->getParam('shipment', []);
        $shipmentItems = $data['items'] ?? [];

        $paramItems = [];
        foreach ($shipmentItems as $shipmentItemId => $shipmentItemQty) {
            if ($shipmentItemQty) {
                $paramItems[] = $shipmentItemId;
            }
        }

        $items = [];

        $collection = $this->saleslistFactory->create()
            ->getCollection()
            ->addFieldToFilter(
                'order_id',
                $orderId
            )
            ->addFieldToFilter(
                'seller_id',
                $sellerId
            )
            ->addFieldToFilter(
                'order_item_id',
                ['in' => $paramItems]
            );
        foreach ($collection as $saleproduct) {
            $orderItemId = $saleproduct['order_item_id'];
            if (isset($shipmentItems[$orderItemId])) {
                $items[$saleproduct['order_item_id']] = $shipmentItems[$orderItemId];
            }
        }

        $itemsArray = $this->_getShippingItemQtys($order, $items);

        $itemsToShip = $itemsArray['data'];

        if (count($itemsToShip) > 0) {
            $shipment = false;
            $shipmentId = 0;
            if (!empty($paramData['shipment_id'])) {
                $shipmentId = $paramData['shipment_id'];
            }
            if ($shipmentId) {
                $shipment = $this->_shipment->load($shipmentId);
            } elseif ($orderId) {
                if ($order->getForcedDoShipmentWithInvoice()) {
                    $this->messageManager
                        ->addError(
                            __('Cannot do shipment for the order separately from invoice.')
                        );
                    $this->helper->logDataInLogger(
                        "Cannot do shipment for the order separately from invoice."
                    );
                }
                if (!$order->canShip()) {
                    $this->messageManager->addError(
                        __('Cannot do shipment for the order.')
                    );
                    $this->helper->logDataInLogger(
                        "Cannot do shipment for the order."
                    );
                }

                $shipment = $this->_prepareShipment(
                    $order,
                    $itemsToShip,
                    $trackingData
                );
                if ($shippingLabel != '') {
                    $shipment->setShippingLabel($shippingLabel);
                }
            }
            if ($shipment) {
                $shipment->getOrder()->setCustomerNoteNotify(
                    !empty($data['send_email'])
                );
                $isNeedCreateLabel = !empty($shippingLabel) && $shippingLabel;
                $shipment->getOrder()->setIsInProcess(true);

                $transactionSave = $this->_objectManager->create(
                    \Magento\Framework\DB\Transaction::class
                )->addObject(
                    $shipment
                )->addObject(
                    $shipment->getOrder()
                );
                $transactionSave->save();

                $shipmentId = $shipment->getId();

                $sellerCollection = $this->mpOrdersModel->create()
                    ->getCollection()
                    ->addFieldToFilter(
                        'order_id',
                        ['eq' => $orderId]
                    )
                    ->addFieldToFilter(
                        'seller_id',
                        ['eq' => $sellerId]
                    );
                foreach ($sellerCollection as $row) {
                    if ($shipment->getId() != '') {
                        $shipmentIds = explode(',', $row->getShipmentId());
                        $shipmentIds[] = $shipment->getId();
                        $row->setShipmentId(implode(',', $shipmentIds));
                        $row->setTrackingNumber($trackingId);
                        $row->setCarrierName($carrier);
                        if ($row->getInvoiceId()) {
                            $row->setOrderStatus(ConstOrderStatus::STATUS_SUCCESSFUL_DELIVERY);
                        } else {
                            $row->setOrderStatus(ConstOrderStatus::STATUS_NEED_CONFIRM);
                        }
                        $row->save();
                    }
                }

                $this->_shipmentSender->send($shipment);

                $order->setIsCreatedShip(true);

                $order->setStatus(ConstOrderStatus::STATUS_SUCCESSFUL_DELIVERY);
                $order->setState(ConstOrderStatus::STATES_COMPLETE);

                $order->setIsShipManual(true);
                $order->setIsCompletedShip(true);
                if (!$order->getData('customer_confirm_expire_date')) {
                    $timeStamp = $this->date->timestamp("+7 days");
                    $expireDate = $this->date->gmtDate('Y-m-d H:i:s', $timeStamp);
                    $order->setData('customer_confirm_expire_date', $expireDate);
                    $order->setData('is_customer_received', false);
                }
                $order->save();
                $shipmentCreatedMessage = __('The shipment has been created.');
                $labelMessage = __('The shipping label has been created.');
                $this->messageManager->addSuccess(
                    $isNeedCreateLabel ? $shipmentCreatedMessage . ' ' . $labelMessage
                        : $shipmentCreatedMessage
                );
            }
        }
    }
}
