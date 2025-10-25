<?php
declare(strict_types=1);

namespace Sway\Sales\Controller\Order;

use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Exception\LocalizedException;

class Refund extends Action
{
    /**
     * Email Template Name
     */
    const NOTIFY_EMAIL_TEMPLATE = 'sway_order_notify_refund_email_template';
    /**
     * @return Redirect
     */
    public function execute()
    {
        $orderId = (int)$this->getRequest()->getParam('order_id');

        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();

        try {
            $order = $this->orderRepository->get($orderId);
            if ($order && $order->canCreditmemo()) {
                $history = $this->getHistoryByOrderId($orderId);
                $mkOrderCollection = $this->getOrderSellerData($orderId);
                $this->notify->sendEmail($mkOrderCollection->getSellerId(),$order, self::NOTIFY_EMAIL_TEMPLATE);
                if ($history) {
                    $order->setData('is_reviewed_ship', true);
                    $history->setData('order_id', $order->getId());
                    $history->setData('is_reviewed_ship', true)->save();
                    $this->orderRepository->save($order);
                    $this->messageManager->addSuccessMessage(__('Yêu cầu hoàn tiền đơn ' . $order->getIncrementId() . ' thành công!'));
                }
            }
        } catch (LocalizedException $e) {
            if ($this->_objectManager->get('Magento\Checkout\Model\Session')->getUseNotice(true)) {
                $this->messageManager->addNoticeMessage($e->getMessage());
            } else {
                $this->messageManager->addErrorMessage($e->getMessage());
            }
        }
        return $resultRedirect->setPath('sales/order/history');
    }
}
