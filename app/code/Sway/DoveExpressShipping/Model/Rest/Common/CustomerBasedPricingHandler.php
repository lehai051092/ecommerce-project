<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Rest\Common;

use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\HTTP\Client\Curl;
use Magento\Framework\Logger\Monolog;
use Sway\DoveExpressShipping\Helper\DoveExpressConfig;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation\CollectionFactory as PickupCollectionFactory;
use Sway\DoveExpressShipping\Model\ResourceModel\Rates\CollectionFactory as RatesCollectionFactory;
use Sway\DoveExpressShipping\Model\Rest\Rest;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory as VietnamLocationCollectionFactory;
use Webkul\Marketplace\Helper\Data;
use Webkul\Marketplace\Model\ResourceModel\Orders\CollectionFactory as WebkulOrdersCollectionFactory;

class CustomerBasedPricingHandler extends Rest
{
    const DEFAULT_SHIPPING_RATES = [
        "carrier_code" => "dove_express_delivery_shipping",
        "method_code" => "dove_express_delivery_shipping",
        "carrier_title" => "Chuyển phát nhanh",
        "method_title" => "Nhận hàng sau 3 ngày đặt.",
        "amount" => 30000,
        "base_amount" => 30000,
        "available" => 1,
        "price_excl_tax" => 30000,
        "price_incl_tax" => 30000
    ];

    /**
     * @var array|int[]
     */
    protected array $serviceCodes = [
        'dove_express_delivery_shipping' => 1,
        'dove_express_shipping' => 2,
        'dove_land_transport_shipping' => 3,
    ];
    protected RatesCollectionFactory $rateCollectionFactory;

    public function __construct(
        Curl $curl,
        DoveExpressConfig $doveExpressConfig,
        Monolog $logger,
        AddressRepositoryInterface $addressRepository,
        VietnamLocationCollectionFactory $vietnamCollectionFactory,
        PickupCollectionFactory $pickupCollectionFactory,
        CustomerRepositoryInterface $customerRepository,
        WebkulOrdersCollectionFactory $webkulOrdersCollection,
        RatesCollectionFactory $ratesCollectionFactory,
        Data $webkulHelper
    )
    {
        $this->rateCollectionFactory = $ratesCollectionFactory;
        parent::__construct($curl, $doveExpressConfig, $logger, $addressRepository, $vietnamCollectionFactory, $pickupCollectionFactory, $customerRepository, $webkulOrdersCollection, $webkulHelper);
    }

    /**
     * @param array $requestData
     * @return array
     * @throws LocalizedException
     */
    public function calculatePriceForCustomer(array $requestData)
    {
        $ratesCurrent = $requestData['rates'] ?? self::DEFAULT_SHIPPING_RATES;
        $allowShippingMethod = $requestData['quoteItem']->getProduct()->getData("sway_allow_shipping_methods") ?? 'dove_express_delivery_shipping';
        if (!$this->doveExpressConfig->isActive()) {
            return $ratesCurrent;
        }
        $selectedShippingAddressId = $requestData['selectedShippingAddressId'];
        $swayDoveExpressPickupStore = $requestData['swayDoveExpressPickupStore'];
//        if(!$this->doveExpressConfig->getCheckPriceConfig()->isActive()) {
//            $ratesData = [];
//        } else {
//            $ratesData = $this->getPriceData($requestData);
//        }
//        $ratesData = [];
        //get province code pick up address, table sway_dove_express_pickup_location
        // swayDoveExpressPickupStore is pickup_location_id ,type in district
        $pickupLocationByDistrict = $this->getPickupLocationById($swayDoveExpressPickupStore);
        $quoteItem = $requestData['quoteItem'];

        $qty = $quoteItem->getQty()?: 1;
        if ($quoteItem->getCustomWeight()) {
            $weight = $quoteItem->getCustomWeight();
        } else if ($quoteItem->getWeight()) {
            $weight = $quoteItem->getWeight();
        } else {
            $weight = 1000;
        }
        $totalWeightKg = $weight * $qty / 1000;
        // find province data
        $pickLocationProvince = $this->getPickupLocationById($pickupLocationByDistrict->getProvinceCode());
        $pickupRegionCode = $pickLocationProvince ? $pickLocationProvince->getRegionCode() : 2;

        //get shipping address province Code
        $customerAddress = $this->addressRepository->getById($selectedShippingAddressId);
        $customerProvinceCodeData = $customerAddress->getCustomAttribute('province_code');
        //province shipping data in table sway_vietnam_location
        if ($customerProvinceCodeData) {
            $customerProvinceCode = $customerProvinceCodeData->getValue();
            $result = $this->getProvinceByProvinceCode($customerProvinceCode);
            $shippingRegionCode = $result ? $result->getRegionCode() : 2;
        } else {
            $shippingRegionCode = 2;
        }
        if ($this->doveExpressConfig->getConfigValue("carriers/dove_express_shipping/active_rates")) {
            $rateCollection = $this->rateCollectionFactory->create()
                ->addFieldToFilter('shipping_method', 'dove_express_shipping')
                ->addFieldToFilter('region_from_code', $pickupRegionCode)
                ->addFieldToFilter('region_to_code', $shippingRegionCode)
                ->getFirstItem();
            $weightCoefficientReduce = ceil($totalWeightKg - $rateCollection->getWeightRecede()) > 0 ? ceil($totalWeightKg - $rateCollection->getWeightRecede()) : 0;
            $priceConfig = $rateCollection->getFirstPrice() + $weightCoefficientReduce * $rateCollection->getCoefficient();
            $price = $priceConfig > 0 ? $priceConfig : $this->doveExpressConfig->getConfigValue('carriers/dove_express_shipping/shipping_cost');
        } else {
            $price = $this->doveExpressConfig->getConfigValue('carriers/dove_express_shipping/shipping_cost');
        }
        $ratesNew = [];
        foreach ($ratesCurrent as $rateCurrent) {
            if (in_array($rateCurrent['method_code'], explode(",", $allowShippingMethod))) {
                if ($rateCurrent['method_code'] !== "dove_express_shipping") {
                    if ($rateCurrent['method_code'] == "freeshipping") {
                        $shippingFee = 0;
                    } else {
                        $shippingFee = $price - 10000;
                    }
                } else  {
                    $shippingFee = $price;
                }
                $rateCurrent['amount'] = $shippingFee;
                $rateCurrent['base_amount'] = $shippingFee;
                $rateCurrent['price_excl_tax'] = $shippingFee;
                $rateCurrent['price_incl_tax'] = $shippingFee;
//                if (!empty($ratesData)
//                    && !empty($ratesData[$rateCurrent['carrier_code']])
//                    && !empty($ratesData[$rateCurrent['carrier_code']]['success'])
//                    && !empty($ratesData[$rateCurrent['carrier_code']]['body'])
//                    && $rateCurrent['method_code'] !== "dove_express_shipping"
//                    && $body = $ratesData[$rateCurrent['carrier_code']]['body']) {
//                    if ($body->status === 200 && empty($body->error_code)) {
//                        $rateCurrent['amount'] = $body->tong_cuoc;
//                        $rateCurrent['base_amount'] = $body->tong_cuoc;
//                        $rateCurrent['price_excl_tax'] = $body->tong_cuoc;
//                        $rateCurrent['price_incl_tax'] = $body->tong_cuoc;
//                    }
//                }
                $ratesNew[] = $rateCurrent;
            }
        }
        return (count($ratesNew) > 0) ? $ratesNew : $ratesCurrent;

    }

    /**
     * @param  $pickupStore
     * @param  $shippingAddressId
     * @param \Magento\Catalog\Model\Product $product
     * @return array
     * @throws LocalizedException
     */
    public function getAvailableMethodByShippingAddress($product, $shippingAddressId = 0)
    {
        $availableMethods = [];
        if (!$this->doveExpressConfig->isActive() || !$this->doveExpressConfig->getCheckPriceConfig()->isActive()) {
            return $availableMethods;
        }

        $weight = $product->getWeight() ?: 0;
        // $weight = $weight * 1000;
        $pickupStore = $product->getData('sway_dove_express_pickup_store');
//        $storePickupCode = $this->getPickupLocationById($pickupStore)->getData('code');
        $allowedMethodsCode = $product->getData('sway_allow_shipping_methods');

        if (!$allowedMethodsCode) {
            throw new LocalizedException(__('There is no avaiable shipping method.'));
        }

        $allowedMethodsCode = explode(',', $allowedMethodsCode);
        $requestData = [
            'swayDoveExpressPickupStore' => $pickupStore,
            'selectedShippingAddressId' => $shippingAddressId,
            'weight' => $weight
        ];
        foreach ($this->serviceCodes as $methodCode => $methodValue) {
            if (!in_array($methodCode, $allowedMethodsCode)) {
                continue;
            }
            $postData = $this->prepareData($requestData, $weight, $methodValue);
            $response = $this->sendPostRequest($postData, $this->doveExpressConfig->getCheckPriceConfig()->getApiEndpoint());
            $body = $response['body'];
            if ($body->status === 200 && empty($body->error_code)) {
                $availableMethods[] = $methodCode;
            }
        }

        return $availableMethods;
    }

    /**
     * @param array $requestData
     * @return array
     * @throws LocalizedException
     */
    private function getPriceData(array $requestData)
    {
        $ratesData = [];

        if ($requestData['quoteItem'] && $requestData['swayDoveExpressPickupStore']) {
            foreach ($this->serviceCodes as $methodCode => $methodValue) {
                $qty = $requestData['quoteItem']->getQty()?: 1;
                $weight = $requestData['quoteItem']->getWeight() ?: 1;
                $totalWeightKg = $weight * $qty;
                $postData = $this->prepareData($requestData, $totalWeightKg, $methodValue);
                $priceInformation = $this->sendPostRequest($postData, $this->doveExpressConfig->getCheckPriceConfig()->getApiEndpoint());
                $ratesData[$methodCode] = $priceInformation;
            }
        }

        return $ratesData;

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
        $storePickupCode = $this->getPickupLocationById($requestData['swayDoveExpressPickupStore'])->getData('code');
        $customerAddressCode = $this->getCustomerAddressCode($requestData['selectedShippingAddressId']);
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
