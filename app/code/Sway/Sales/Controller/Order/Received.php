<?php
declare(strict_types=1);

namespace Sway\Sales\Controller\Order;

use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Exception\LocalizedException;
use Magento\Sales\Model\Order;
use \Sway\Checkout\Const\OrderStatus as ConstOrderStatus;

class Received extends Action
{
    /**
     * Email Template Name
     */
    const NOTIFY_EMAIL_TEMPLATE_FOR_SELLER = 'sway_order_notify_received_for_seller_email_template';

    /**
     * @return Redirect
     */
    public function execute()
    {
        $orderId = (int)$this->getRequest()->getParam('order_id');
        $resultRedirect = $this->resultRedirectFactory->create();

        try {
            $order = $this->orderRepository->get($orderId);
            if ($order && $order->getState() === ConstOrderStatus::STATES_COMPLETE && $order->getStatus() === ConstOrderStatus::STATUS_SUCCESSFUL_DELIVERY) {
                $history = $this->getHistoryByOrderId($orderId);
                if ($history->getOrderId()) {
                    $history->setData('is_customer_received', true)->save();
                }
                $order->setData('is_customer_received', true);
                $order->setStatus(Order::STATE_COMPLETE);
                $mkOrderCollection = $this->getOrderSellerData($orderId);
                $mkOrderCollection->setOrderStatus(Order::STATE_COMPLETE);
                $mkOrderCollection->save();
                $this->orderRepository->save($order);
                $this->notify->sendEmail($mkOrderCollection->getSellerId(), $order, self::NOTIFY_EMAIL_TEMPLATE_FOR_SELLER);
                $this->messageManager->addSuccessMessage(
                    __(
                        'Bạn xác nhận đơn hàng #%1 đã giao thành công!. Vui lòng đánh giá sản phầm.',
                        $order->getIncrementId()
                    )
                );
            }
        } catch (LocalizedException $e) {
            if ($this->_objectManager->get('Magento\Checkout\Model\Session')->getUseNotice(true)) {
                $this->messageManager->addNoticeMessage($e->getMessage());
            } else {
                $this->messageManager->addErrorMessage($e->getMessage());
            }
        }
        return $resultRedirect->setPath('accounttab/product/review');
    }
}
