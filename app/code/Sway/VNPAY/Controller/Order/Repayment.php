<?php
declare(strict_types=1);

namespace Sway\VNPAY\Controller\Order;

use Magento\Framework\App\ActionInterface;

class Repayment extends \Sway\VNPAY\Controller\Order
{
    public function execute()
    {
        try {
            $orderId = $this->request->getParam('order_id');
            $order = $this->orderRepository->get($orderId);
            $customerId = $order->getCustomerId();
            if ($this->customerSessionFactory->create()->getCustomerId() != $customerId) {
                return $this->redirectFactory->create()->setPath('sales/order/history');
            }
            $url = $this->checkout->createPaymentUrl($order);
            return $this->redirectFactory->create()->setUrl($url);
        } catch (\LogicException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            return $this->redirectFactory->create()->setPath('sales/order/history');
        }
    }
}
