<?php
declare(strict_types=1);

namespace Sway\Sales\Controller\Order;

use Magento\Framework\App\Action\Context;
use Magento\Framework\DataObject;
use Magento\Sales\Api\OrderManagementInterface;
use Magento\Sales\Model\OrderRepository;
use Sway\DoveExpressShipping\Helper\DoveExpressConfig;
use Sway\Sales\Model\Notify;
use Webkul\Marketplace\Model\OrdersFactory as MpOrdersModel;

abstract class Action extends \Magento\Framework\App\Action\Action
{
    /**
     * @var OrderRepository
     */
    protected OrderRepository $orderRepository;

    /**
     * @var DoveExpressConfig
     */
    protected DoveExpressConfig $doveExpressConfig;

    /**
     * @var OrderManagementInterface
     */
    protected OrderManagementInterface $orderManagementInterface;
    /**
     * @var MpOrdersModel
     */
    protected MpOrdersModel $mpOrdersModel;
    protected Notify $notify;

    /**
     * Action constructor.
     *
     * @param Context $context
     * @param OrderRepository $orderRepository
     * @param DoveExpressConfig $doveExpressConfig
     * @param OrderManagementInterface $orderManagementInterface
     * @param MpOrdersModel $mpOrdersModel
     * @param Notify $notify
     */
    public function __construct(
        Context $context,
        OrderRepository $orderRepository,
        DoveExpressConfig $doveExpressConfig,
        OrderManagementInterface $orderManagementInterface,
        MpOrdersModel $mpOrdersModel,
        Notify $notify
    ) {
        parent::__construct($context);
        $this->orderRepository = $orderRepository;
        $this->doveExpressConfig = $doveExpressConfig;
        $this->orderManagementInterface = $orderManagementInterface;
        $this->mpOrdersModel = $mpOrdersModel;
        $this->notify = $notify;
    }

    /**
     * @param $orderId
     * @return DataObject
     */
    public function getHistoryByOrderId($orderId)
    {
        return $this->doveExpressConfig->getHistoryCollection()
            ->addFieldToSelect('*')
            ->addFieldToFilter('order_id', $orderId)
            ->getFirstItem();
    }

    /**
     * @param $orderId
     * @return DataObject
     */

    public function getOrderSellerData($orderId)
    {
        return $this->mpOrdersModel->create()
            ->getCollection()
            ->addFieldToFilter('order_id', $orderId)->getFirstItem();
    }
}
