<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\ViewModel\Tracking;

use Exception;
use Magento\Framework\DataObject;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Sales\Model\Order;
use Sway\DoveExpressShipping\Helper\DoveExpressConfig;
use Sway\DoveExpressShipping\Model\Rest\Common\BillTracking;

class Popup implements ArgumentInterface
{
    public array $isAllowCarrierMethodArr = [
        'dove_express_delivery_shipping',
        'dove_express_shipping',
        'dove_land_transport_shipping',
    ];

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
        '15' => 'Đã lấy hàng',
        '17' => 'Đã về trung tâm khai thác Miền Nam',
        '18' => 'Đã về trung tâm khai thác Miền Trung',
        '19' => 'Đã về trung tâm khai thác tỉnh',
        '20' => 'Đã về trung tâm khai thác Miền Bắc',
        '21' => 'Đã về trung tâm khai thác huyện xã',
    ];

    public array $STATUS_DOVE_EXPRESS_TRACKING_NEW = [
        '12' => 'Mới tạo',
        '13' => 'Đang lấy hàng',
    ];

    public array $STATUS_DOVE_EXPRESS_TRACKING_FAILED = [
        '14' => 'Hủy',
        '5' => 'Đã hoàn',
        '4' => 'Không phát được',
        '16' => 'Lấy không thành công',
    ];

    /**
     * @var DoveExpressConfig
     */
    private DoveExpressConfig $doveExpressConfig;

    /**
     * @var BillTracking
     */
    private BillTracking $billTracking;

    /**
     * Popup constructor.
     * @param DoveExpressConfig $doveExpressConfig
     * @param BillTracking $billTracking
     */
    public function __construct(
        DoveExpressConfig $doveExpressConfig,
        BillTracking $billTracking
    ) {
        $this->doveExpressConfig = $doveExpressConfig;
        $this->billTracking = $billTracking;
    }

    /**
     * @param $carrierCode
     * @return bool
     */
    public function isAllowCarrierMethod($carrierCode)
    {
        return in_array($carrierCode, $this->isAllowCarrierMethodArr);
    }

    /**
     * @param $cBill
     * @return mixed|null
     * @throws Exception
     */
    public function getTrackingInformation($cBill)
    {
        $response = $this->billTracking->execute($cBill);
        if ($response && $response->status === 200) {
            $history = $this->getHistoryByCBill($cBill);
            $history->setData('tracking_data', json_encode($response));
            if (!empty($this->STATUS_DOVE_EXPRESS_TRACKING_SUCCESS[end($response->tracking)->c_code])) {
                $order = $this->doveExpressConfig->getOrderById($history->getData('order_id'));
                if ($order) {
                    $history->setData('is_completed_ship', true);
                    $order->setData('is_completed_ship', true);
                    $order->setState(Order::STATE_COMPLETE)->setStatus(Order::STATE_COMPLETE);
                    $this->doveExpressConfig->handleSaveExpirePeriod($order);
                    $order->save();

                    $mkpOrder = $this->doveExpressConfig->getMkpOrderByOrderId($order->getEntityId());
                    $mkpOrder?->setData('order_status', Order::STATE_COMPLETE)->save();
                }
            }
            $history->save();

            return $response->tracking;
        }

        return null;
    }

    /**
     * @param $c_code
     * @return string
     */
    public function getImageNameByStatusId($c_code)
    {
        $result = '';

        switch ($c_code) {
            case !empty($this->STATUS_DOVE_EXPRESS_TRACKING_SUCCESS[$c_code]):
                $result = 'delivery-man.svg';
                break;
            case !empty($this->STATUS_DOVE_EXPRESS_TRACKING_IN_PROGRESS[$c_code]):
                $result = 'delivery-bike.svg';
                break;
            case !empty($this->STATUS_DOVE_EXPRESS_TRACKING_NEW[$c_code]):
                $result = 'delivery-box.svg';
                break;
            default:
                break;
        }

        return $result;
    }

    /**
     * @param $c_code
     * @return string
     */
    public function getResultProgressBarByStatusId($c_code)
    {
        $result = '';

        switch ($c_code) {
            case !empty($this->STATUS_DOVE_EXPRESS_TRACKING_SUCCESS[$c_code]):
                $result = 'success';
                break;
            case !empty($this->STATUS_DOVE_EXPRESS_TRACKING_IN_PROGRESS[$c_code]):
                $result = 'progress';
                break;
            case !empty($this->STATUS_DOVE_EXPRESS_TRACKING_NEW[$c_code]):
                $result = 'new';
                break;
            case !empty($this->STATUS_DOVE_EXPRESS_TRACKING_FAILED[$c_code]):
                $result = 'failed';
                break;
            default:
                break;
        }

        return $result;
    }

    /**
     * @param $cBill
     * @return DataObject
     */
    public function getHistoryByCBill($cBill)
    {
        return $this->doveExpressConfig->getHistoryCollection()
            ->addFieldToSelect('*')
            ->addFieldToFilter('c_bill', $cBill)
            ->getFirstItem();
    }

    /**
     * @param $storePickupCode
     * @return DataObject
     */
    public function getStorePickupByCode($storePickupCode)
    {
        return $this->doveExpressConfig->getPickupLocationCollection()
            ->addFieldToSelect('*')
            ->addFieldToFilter('code', $storePickupCode)
            ->getFirstItem();
    }

    /**
     * @param $storePickupCode
     * @return string
     */
    public function getNameStorePickupByCode($storePickupCode)
    {
        $storePickup = $this->getStorePickupByCode($storePickupCode);
        return $storePickup ? $storePickup->getData('name') : '';
    }
}
