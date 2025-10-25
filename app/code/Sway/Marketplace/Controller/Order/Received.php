<?php
declare(strict_types=1);

namespace Sway\Marketplace\Controller\Order;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Exception\LocalizedException;
use Magento\Sales\Api\OrderManagementInterface;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\OrderRepository;
use Sway\Checkout\Const\OrderStatus as ConstOrderStatus;
use Webkul\Marketplace\Model\OrdersFactory as MpOrdersModel;

class Received  extends \Magento\Framework\App\Action\Action
{
    /**
     * @var OrderRepository
     */
    protected OrderRepository $orderRepository;

    /**
     * @var OrderManagementInterface
     */
    protected OrderManagementInterface $orderManagementInterface;
    /**
     * @var MpOrdersModel
     */
    protected MpOrdersModel $mpOrdersModel;

    /**
     * @param Context $context
     * @param OrderRepository $orderRepository
     * @param OrderManagementInterface $orderManagementInterface
     * @param MpOrdersModel $mpOrdersModel
     */
    public function __construct(
        Context $context,
        OrderRepository $orderRepository,
        OrderManagementInterface $orderManagementInterface,
        MpOrdersModel $mpOrdersModel,
    ) {
        parent::__construct($context);
        $this->orderRepository = $orderRepository;
        $this->orderManagementInterface = $orderManagementInterface;
        $this->mpOrdersModel = $mpOrdersModel;
    }

    /**
     * @return Redirect
     */
    public function execute()
    {
        $orderId = (int)$this->getRequest()->getParam('id');

        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();

        try {
            $order = $this->orderRepository->get($orderId);
            if ($order && $order->getState() === ConstOrderStatus::STATES_COMPLETE && $order->getStatus() === ConstOrderStatus::STATUS_SUCCESSFUL_DELIVERY) {
                $order->setData('is_customer_received', true);
                $order->setStatus(Order::STATE_COMPLETE);
                $mkOrderCollection = $this->getOrderSellerData($orderId);
                $mkOrderCollection->setOrderStatus(Order::STATE_COMPLETE);
                $mkOrderCollection->save();
                $this->orderRepository->save($order);
                $this->messageManager->addSuccessMessage(
                    __(
                        'Đơn hàng %1 đã hoàn thành!.',
                        $order->getIncrementId()
                    )
                );

            } else {
                var_dump(111);
                die('dsadas');
            }
        } catch (LocalizedException $e) {
            if ($this->_objectManager->get('Magento\Checkout\Model\Session')->getUseNotice(true)) {
                $this->messageManager->addNoticeMessage($e->getMessage());
            } else {
                $this->messageManager->addErrorMessage($e->getMessage());
            }
        }
        return $resultRedirect->setPath(
            'marketplace/order/view',
            [
                'id' => $orderId
            ]
        );
    }

    public function getOrderSellerData($orderId)
    {
        return $this->mpOrdersModel->create()
            ->getCollection()
            ->addFieldToFilter('order_id', $orderId)->getFirstItem();
    }
}
