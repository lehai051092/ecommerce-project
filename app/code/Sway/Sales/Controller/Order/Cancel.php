<?php
declare(strict_types=1);

namespace Sway\Sales\Controller\Order;

use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Exception\LocalizedException;

class Cancel extends \Sway\Sales\Controller\Order\Action
{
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
            if ($order && $order->canCancel()) {
                $this->orderManagementInterface->cancel($order->getEntityId());
                $mkOrderCollection = $this->getOrderSellerData($orderId);
                $mkOrderCollection->setTrackingNumber('canceled');
                $mkOrderCollection->setCarrierName('canceled');
                $mkOrderCollection->setIsCanceled(1);
                $mkOrderCollection->setOrderStatus('canceled');
                $mkOrderCollection->save();
                $history = $this->getHistoryByOrderId($orderId);
                if ($history) {
                    $order->setData('is_canceled_ship', true);
                    $history->setData('order_id', $order->getId());
                    $history->setData('is_canceled_ship', true)->save();
                    $this->orderRepository->save($order);
                    $this->messageManager->addSuccessMessage(__('Huỷ đơn ' . $order->getIncrementId() . ' thành công!'));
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
