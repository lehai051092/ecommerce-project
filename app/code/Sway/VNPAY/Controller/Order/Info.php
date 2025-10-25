<?php
declare(strict_types=1);

namespace Sway\VNPAY\Controller\Order;

use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\View\Result\PageFactory;
use Magento\Sales\Api\OrderRepositoryInterface;
use Sway\VNPAY\Model\Checkout;

/**
 * Class Sway\VNPAY\Controller\Order\Info
 */
class Info extends \Sway\VNPAY\Controller\Order
{
    /**
     * @return Json
     */
    public function execute() {
        $result = [
            'success' => false,
            'url' => false,
            'message' => ''
        ];

        try {
            $id = $this->request->getParam('order_id');
            $orderIds = $this->checkoutSession->getLastOrderIds() ?? [];
            $orderIds = array_keys($orderIds);
            $orderIds = $orderIds ?: [$id];
            $orders = $this->orderCollectionFactory->create()->addFieldToFilter('entity_id', ['in' => $orderIds]);
            if (count($orders)) {
                $result['url'] = $this->checkout->createPaymentUrlMultiOrder($orders);
            }
            $result['success'] = true;
            $this->checkoutSession->setLastOrderIds([]);
        } catch (LocalizedException $exception) {
            $this->jsonFac->setHttpResponseCode(400);
            $result['message'] = $exception->getMessage();
        }  catch (\Exception $e) {
            $this->jsonFac->setHttpResponseCode(500);
            $result['message'] = __('Đã xảy ra lỗi khi xử lý đơn hàng. Vui lòng liên hệ để chúng tôi có thể hỗ trợ bạn');
        }

        $this->jsonFac->setData($result);

        return $this->jsonFac;
    }
}
