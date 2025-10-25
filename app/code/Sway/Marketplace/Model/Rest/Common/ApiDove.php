<?php
declare(strict_types=1);

namespace Sway\Marketplace\Model\Rest\Common;

use Magento\Framework\Exception\LocalizedException;
use Sway\DoveExpressShipping\Model\Rest\Rest;

class ApiDove extends Rest
{
    protected array $serviceCodes = [
        'dove_express_delivery_shipping_dove_express_delivery_shipping' => 1,
        'dove_express_shipping_dove_express_shipping' => 2,
        'dove_land_transport_shipping_dove_land_transport_shipping' => 3,
    ];

    /**
     * @param $pickUp
     * @param $shippingAddress
     * @param $weight
     * @param $shippingMethod
     * @return int
     * @throws LocalizedException
     */
    public function checkDoveHasDeliveryOrder($pickUp, $shippingAddress, $weight, $shippingMethod)
    {
        $requestData = [
            'pickUp' => $pickUp,
            'shippingAddressId' => $shippingAddress,
        ];
        $postData = $this->prepareData($requestData, $weight, $this->serviceCodes[$shippingMethod]);
        $responseApiDove = $this->sendPostRequest($postData, $this->doveExpressConfig->getCheckPriceConfig()->getApiEndpoint());
        if ($responseApiDove['success'] && !empty($responseApiDove['body'])) {
            return $responseApiDove['body']->status;
        } else {
            return \Magento\Framework\Webapi\Exception::HTTP_BAD_REQUEST;
        }
    }

    public function getPickupLocationById($pickupLocationId)
    {
        return $this->pickupCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('pickup_location_id', $pickupLocationId)
            ->getFirstItem();
    }

    /**
     * @param array $requestData
     * @param $weight
     * @param int $serviceCode
     * @return array
     * @throws LocalizedException
     */
    private function prepareData(array $requestData, $weight, int $serviceCode = 1)
    {
        $workArea = $this->doveExpressConfig->getCheckPriceConfig()->getWorkArea();
        $paymentMethod = $this->doveExpressConfig->getCheckPriceConfig()->getPaymentMethod();
        $storePickupCode = $this->getPickupLocationById($requestData['pickUp'])->getData('code');
        $customerAddressCode = $this->getCustomerAddressCode($requestData['shippingAddressId']);
        return [
            'vung_lam_viec' => $workArea,
            'quan_huyen_gui' => $storePickupCode,
            'quan_huyen_code' => $customerAddressCode,
            'dich_vu_code' => $serviceCode,
            'khoi_luong' => $weight,
            'hinh_thuc_thanh_toan' => $paymentMethod,
        ];
    }


}
