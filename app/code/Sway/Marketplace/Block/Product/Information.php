<?php

namespace Sway\Marketplace\Block\Product;

use Magento\Framework\View\Element\Template;
use Sway\Marketplace\Model\Source\SwayDoveExpressPickupStore;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation\CollectionFactory as PickupLocationCollectionFactory;

class Information extends Template
{
    /**
     * @var \Webkul\Marketplace\Helper\Data
     */
    protected $sellerHelper;
    /**
     * @var PickupLocationCollectionFactory
     */
    protected $pickupLocationCollectionFactory;
    /**
     * @var \Magento\Catalog\Model\ProductFactory
     */
    protected $productFactory;

    /**
     * @param Template\Context $context
     * @param \Webkul\Marketplace\Helper\Data $sellerHelper
     * @param SwayDoveExpressPickupStore $doveExpressPickupStore
     * @param PickupLocationCollectionFactory $pickupLocationCollectionFactory
     * @param \Magento\Catalog\Model\ProductFactory $productFactory
     * @param array $data
     */
    public function __construct(
        Template\Context                $context,
        \Webkul\Marketplace\Helper\Data $sellerHelper,
        SwayDoveExpressPickupStore      $doveExpressPickupStore,
        PickupLocationCollectionFactory $pickupLocationCollectionFactory,
        \Magento\Catalog\Model\ProductFactory $productFactory,
        array                           $data = []
    )
    {
        parent::__construct($context, $data);
        $this->sellerHelper = $sellerHelper;
        $this->doveExpressPickupStore = $doveExpressPickupStore;
        $this->pickupLocationCollectionFactory = $pickupLocationCollectionFactory;
        $this->productFactory = $productFactory;
    }

    public function getSeller()
    {
        return $this->sellerHelper->getSeller();
    }


    public function getCurrentProduct()
    {
        $productId = $this->getRequest()->getParam('id');
        return $this->productFactory->create()->load($productId);
    }

    public function getJsLayout()
    {
        $productData = $this->getCurrentProduct();
        $sellerData = $this->getSeller();
        if ($productData->getData("sway_dove_express_pickup_store") || $sellerData['store_pickup']) {
            if ($productData->getData("sway_dove_express_pickup_store")) {
                $sellerPickupDistrict = $productData->getData("sway_dove_express_pickup_store");
            } else {
                $sellerPickupDistrict = $sellerData['store_pickup'];
            }
            $sellerPickupDistrictData = $this->getPickupLocationById($sellerPickupDistrict);
            if ($sellerPickupDistrictData) {
                $sellerPickupRegionData = $this->getPickupLocationById($sellerPickupDistrictData->getRegionCode());
                $sellerPickupProvinceData = $this->getPickupLocationById($sellerPickupDistrictData->getProvinceCode());
                if ($sellerPickupRegionData && $sellerPickupProvinceData) {
                    $defaultProvinceOptions = $this->getProvincesOfRegion($sellerPickupDistrictData->getRegionCode());
                    $defaultDistrictOptions = $this->getDistricsOfProvince($sellerPickupDistrictData->getProvinceCode());


                    $this->jsLayout['components']['seller-pickup-information']['children']['region_pickup_id']['defaultValue'] =  $sellerPickupRegionData->getPickupLocationId();

                    $this->jsLayout['components']['seller-pickup-information']['children']['province_pickup_id']['defaultValue'] =  $sellerPickupProvinceData->getPickupLocationId();
                    $this->jsLayout['components']['seller-pickup-information']['children']['province_pickup_id']['defaultOptions'] = $defaultProvinceOptions;

                    $this->jsLayout['components']['seller-pickup-information']['children']['store_pickup']['defaultValue'] = $sellerPickupDistrictData->getPickupLocationId();
                    $this->jsLayout['components']['seller-pickup-information']['children']['store_pickup']['defaultOptions'] = $defaultDistrictOptions;
                }
            }
        }
        return parent::getJsLayout();
    }

    public function getPickupLocationById($pickupLocationId) {
        return $this->pickupLocationCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('pickup_location_id', $pickupLocationId)
            ->getFirstItem();
    }

    /**
     * @return false|string
     */
    public function getPickupDataJson()
    {
        return $this->doveExpressPickupStore->getPickupDataJson();
    }

    public function getProvincesOfRegion($regionCode)
    {
        $provinces = $this->pickupLocationCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('type', "province")
            ->addFieldToFilter('region_code', $regionCode);
        $result = [
            [
                'label' => 'None',
                'value' => ''
            ]
        ];

        foreach ($provinces as $province) {
            $result[] = [
                'label' => $province->getName(),
                'value' => $province->getPickupLocationId(),
                'id' => $province->getPickupLocationId(),
                'parent_id' => $province->getParentId(),
                'region_code' => $province->getRegionCode(),
                'province_code' => $province->getProvinceCode() ?? 0
            ];
        }

        return $result;
    }

    public function getDistricsOfProvince($provinceCode)
    {
        $districts = $this->pickupLocationCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('type', "district")
            ->addFieldToFilter('province_code', $provinceCode);
        $result = [
            [
                'label' => 'None',
                'value' => ''
            ]
        ];

        foreach ($districts as $district) {
            $result[] = [
                'label' => $district->getName(),
                'value' => $district->getPickupLocationId(),
                'id' => $district->getPickupLocationId(),
                'parent_id' => $district->getParentId(),
                'region_code' => $district->getRegionCode(),
                'province_code' => $district->getProvinceCode() ?? 0
            ];
        }
        return $result;
    }
}
