<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Action\Bill;

use Exception;
use Magento\Sales\Model\Order;
use Sway\DoveExpressShipping\Model\Action\Bill;
use Sway\Checkout\Const\OrderStatus as ConstOrderStatus;
class Tracking extends Bill
{
    public array $STATUS_DOVE_EXPRESS_TRACKING_SUCCESS = [
        '9' => 'Đã phát thành công',
    ];

    public array $STATUS_DOVE_EXPRESS_TRACKING_IN_PROGRESS = [
        '1' => 'Đã về bưu cục phát Hà Nội',
        '2' => 'Đã về bưu cục phát TP. HCM',
        '3' => 'Đang đi phát',
        '6' => 'Đã tiếp nhận bưu phẩm',
        '71' => 'Đã về trung tâm khai thác Hà Nội',
        '72' => 'Đã về trung tâm khai thác HCM',
        '73' => 'Đã về trung tâm khai thác Đà Nẵng',
        '8' => 'Đã về bưu cục phát Đà Nẵng',
        '10' => 'Đã đóng chuyến đi',
        '11' => 'Đã về trung tâm xử lý hàng chưa phát được',
        '12' => 'Mới tạo',
        '13' => 'Đang lấy hàng',
        '15' => 'Đã lấy hàng',
        '17' => 'Đã về trung tâm khai thác Miền Nam',
        '18' => 'Đã về trung tâm khai thác Miền Trung',
        '19' => 'Đã về trung tâm khai thác tỉnh',
        '20' => 'Đã về trung tâm khai thác Miền Bắc',
        '21' => 'Đã về trung tâm khai thác huyện xã',
    ];

    public array $STATUS_DOVE_EXPRESS_TRACKING_REVIEW = [
        '4' => 'Không phát được',
        '5' => 'Đã hoàn',
        '16' => 'Lấy không thành công',
    ];

    public array $STATUS_DOVE_EXPRESS_TRACKING_FAILED = [
        '14' => 'Hủy',
    ];

    /**
     * @throws Exception
     */
    public function execute()
    {
//        $histories = $this->doveExpressConfig->getHistoryCollection()
//            ->addFieldToSelect('*')
//            ->addFieldToFilter('is_created_ship', true)
//            ->addFieldToFilter('status', ConstOrderStatus::STATUS_DELIVERING)
//            ->addFieldToFilter('is_canceled_ship', false)
//            ->addFieldToFilter('is_refunded_ship', false)
//            ->addFieldToFilter('is_reviewed_ship', false)
//            ->addFieldToFilter('is_completed_ship', false)
//            ->setPageSize($this->doveExpressConfig->getTrackingBillConfig()->getNumberOfExecutableObjects());
//
//        if ($histories->count() <= 0) {
//            return $this;
//        }
//
//        foreach ($histories as $history) {
//            $billInfo = $this->billTracking->execute($history->getData('c_bill'));
//            $history->setData('tracking_data', json_encode($billInfo));
//
//            if ($billInfo || $billInfo->status === 200 || $history->getData('c_bill') === $billInfo->bill->C_BILL) {
//                $orderId = $history->getData('order_id');
//                $order = $this->doveExpressConfig->getOrderById($orderId);
//                if (!$order) {
//                    return $this;
//                }
//
//                $c_code = end($billInfo->tracking)->c_code;
//                switch (!empty($c_code)) {
//                    case !empty($this->STATUS_DOVE_EXPRESS_TRACKING_FAILED[$c_code]):
//                        $this->doveExpressConfig->refund($order);
//                        $history->setData('is_refunded_ship', true);
//                        $order->setData('is_refunded_ship', true);
//                        $order->setState(Order::STATE_CLOSED)->setStatus(Order::STATE_CLOSED);
//                        break;
//                    case !empty($this->STATUS_DOVE_EXPRESS_TRACKING_REVIEW[$c_code]):
//                        $history->setData('is_reviewed_ship', true);
//                        $order->setData('is_reviewed_ship', true);
//                        break;
//                    case !empty($this->STATUS_DOVE_EXPRESS_TRACKING_SUCCESS[$c_code]):
//                        $history->setData('is_completed_ship', true);
//                        $order->setData('is_completed_ship', true);
//                        $order->setState(ConstOrderStatus::STATES_COMPLETE)->setStatus(ConstOrderStatus::STATUS_SUCCESSFUL_DELIVERY);
//                        $this->doveExpressConfig->handleSaveExpirePeriod($order);

//                        $mkpOrder = $this->doveExpressConfig->getMkpOrderByOrderId($order->getEntityId());
//                        $mkpOrder?->setData('order_status', ConstOrderStatus::STATUS_SUCCESSFUL_DELIVERY)->save();
//                        br    eak;
//                    default:
//                        break;
//                }
//
//                $order->save();
//            }
//
//            $history->save();
//        }
//
//        return $this;
    }
}
