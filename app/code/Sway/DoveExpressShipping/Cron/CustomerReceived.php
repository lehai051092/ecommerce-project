<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Cron;

use Magento\Sales\Model\Order;
use Psr\Log\LoggerInterface;
use Sway\Checkout\Const\OrderStatus as ConstOrderStatus;
use Sway\DoveExpressShipping\Helper\DoveExpressConfig;
use Sway\DoveExpressShipping\Model\Action\Bill\Handler as BillHandler;

class CustomerReceived extends Handler
{
    /**
     * @var DoveExpressConfig
     */
    private DoveExpressConfig $doveExpressConfig;

    /**
     * CustomerReceived constructor.
     * @param LoggerInterface $logger
     * @param BillHandler $handler
     * @param DoveExpressConfig $doveExpressConfig
     */
    public function __construct(
        LoggerInterface $logger,
        BillHandler $handler,
        DoveExpressConfig $doveExpressConfig,
    ) {
        parent::__construct($logger, $handler);
        $this->doveExpressConfig = $doveExpressConfig;
    }

    /**
     * @return $this
     * @throws \Exception
     */
    public function execute()
    {
        if (!$this->doveExpressConfig->isActive() || !$this->doveExpressConfig->getCustomerReceivedConfig()->isActive()) {
            return $this;
        }
        $orderSuccessfulDelivery = $this->doveExpressConfig->getOrderCollection()
            ->addFieldToFilter('status', ConstOrderStatus::STATUS_SUCCESSFUL_DELIVERY )
            ->addFieldToFilter(
                'customer_confirm_expire_date',
                [
                    ['lteq' => $this->doveExpressConfig->getDateTime()->gmtDate(),'notnull' => true],
                    ['null' => true]
                ]
            );
        if(count($orderSuccessfulDelivery) > 0) {
            foreach ($orderSuccessfulDelivery as $order) {
                if ($order->getCustomerConfirmExpireDate()) {
                    $order->setData('is_customer_received', true);
                    $mkpOrder = $this->doveExpressConfig->getMkpOrderByOrderId($order->getEntityId());
                    $mkpOrder?->setData('order_status', ConstOrderStatus::STATES_COMPLETE)->save();
                    $order->setStatus(ConstOrderStatus::STATES_COMPLETE);
                } else {
                    $this->doveExpressConfig->handleSaveExpirePeriod($order);
                    $mkpOrder = $this->doveExpressConfig->getMkpOrderByOrderId($order->getEntityId());
                    $mkpOrder?->setData('order_status', ConstOrderStatus::STATUS_SUCCESSFUL_DELIVERY)->save();
                }
                $order->save();

            }
        }
        return $this;
    }
}
