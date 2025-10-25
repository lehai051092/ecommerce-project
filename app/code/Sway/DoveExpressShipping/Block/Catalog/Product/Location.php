<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Block\Catalog\Product;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Block\Product\Context;
use Magento\Catalog\Block\Product\View;
use Magento\Catalog\Helper\Product;
use Magento\Catalog\Model\ProductTypes\ConfigInterface;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollection;
use Magento\Customer\Model\Session;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Locale\FormatInterface;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\Stdlib\StringUtils;
use Magento\Framework\Url\EncoderInterface;
use Magento\Shipping\Model\CarrierFactory;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation\CollectionFactory as DovePickupLocation;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory as LocationCollectionFactory;

class Location extends View
{
    /**
     * @var DovePickupLocation
     */
    protected $pickupLocationFactory;

    /**
     * @var DovePickupLocation
     */
    protected $categoryCollectionFactory;

    /**
     * @var CarrierFactory
     */
    protected $carrierFactory;

    protected $locationCollectionFactory;

    /**
     * Location constructor.
     * @param Context $context
     * @param EncoderInterface $urlEncoder
     * @param \Magento\Framework\Json\EncoderInterface $jsonEncoder
     * @param StringUtils $string
     * @param Product $productHelper
     * @param ConfigInterface $productTypeConfig
     * @param FormatInterface $localeFormat
     * @param Session $customerSession
     * @param ProductRepositoryInterface $productRepository
     * @param PriceCurrencyInterface $priceCurrency
     * @param DovePickupLocation $pickupLocationFactory
     * @param CategoryCollection $categoryCollectionFactory
     * @param CarrierFactory $carrierFactory
     * @param array $data
     */
    public function __construct(
        Context $context,
        EncoderInterface $urlEncoder,
        \Magento\Framework\Json\EncoderInterface $jsonEncoder,
        StringUtils $string,
        Product $productHelper,
        ConfigInterface $productTypeConfig,
        FormatInterface $localeFormat,
        Session $customerSession,
        ProductRepositoryInterface $productRepository,
        PriceCurrencyInterface $priceCurrency,
        DovePickupLocation $pickupLocationFactory,
        CategoryCollection $categoryCollectionFactory,
        CarrierFactory $carrierFactory,
        LocationCollectionFactory $locationCollectionFactory,
        array $data = []
    ) {
        parent::__construct(
            $context,
            $urlEncoder,
            $jsonEncoder,
            $string,
            $productHelper,
            $productTypeConfig,
            $localeFormat,
            $customerSession,
            $productRepository,
            $priceCurrency,
            $data
        );
        $this->pickupLocationFactory = $pickupLocationFactory;
        $this->categoryCollectionFactory = $categoryCollectionFactory;
        $this->carrierFactory = $carrierFactory;
        $this->locationCollectionFactory = $locationCollectionFactory;
    }

    /**
     * @return string[]
     */
    public function getSwayAllowShippingMethods()
    {
        $result = [];

        if ($this->getProduct()->getData('sway_allow_shipping_methods')) {
            $allowCarriersCode = explode(',', $this->getProduct()->getData('sway_allow_shipping_methods'));

            foreach ($allowCarriersCode as $carrierCode) {
                $method = $this->carrierFactory->create($carrierCode, $this->getProduct()->getStoreId());
                if ($method) {
                    $result[$carrierCode] = $method->getConfigData('title');
                }
            }

            return $result;
        }

        return $result;
    }

    public function getSwayLocation()
    {
        $result = [];
        if ($this->getProduct()->getData('sway_vietnam_location')) {
            $swayVietNamLocation = $this->getProduct()->getData('sway_vietnam_location');
            $collectionFilterByLocationAssign = $this->locationCollectionFactory->create();
            $collectionFilterByLocationAssign->addFieldToFilter('vietnamlocation_id',['in'=> $swayVietNamLocation]);

            foreach($collectionFilterByLocationAssign->getData() as $data) {
                $result[] = $data['name'];
            }
        }

        return empty($result) ? null : implode(',', $result);
    }

    /**
     * @return string|null
     */
    public function getPickUpLocationTitle()
    {
        $fullTitle = '';
        $product = $this->getProduct();
        $location = $this->getLocationById($product->getData('sway_dove_express_pickup_store'));

        if ($location && $location->getCodeName() !='quoc_te') {
//            $regionCode = $location->getData('region_code');
            $provinceCode = $location->getData('province_code');
            if ($provinceCode > 0) {
                $provinceLocation = $this->getLocationById($provinceCode);
//                $regionLocation = $this->getLocationById($regionCode);
//                $fullTitle = $regionLocation->getName() . ', ' . $provinceLocation->getName() . ', ' . $location->getName();
                $fullTitle = $provinceLocation->getName() . ', ' . $location->getName();
            } elseif ((int)$provinceCode === 0) {
//                $regionLocation = $this->getLocationById($regionCode);
                $fullTitle = $location->getName();
//                $fullTitle = $regionLocation->getName() . ', ' . $location->getName();
            }
        }

        return $fullTitle ?? null ;
    }

    /**
     * @return string
     * @throws NoSuchEntityException
     */
    public function getUrlCategoryView()
    {
        $url = '';
        $product = $this->getProduct();
        $categoryIds = $product->getCategoryIds();

        if (count($categoryIds) > 0) {
            foreach ($categoryIds as $categoryId) {
                $category = $this->categoryCollectionFactory->create()
                    ->addFieldToSelect('*')
                    ->addFieldToFilter('entity_id', $categoryId)
                    ->getFirstItem();

                if ($category) {
                    $storeCode = $this->_storeManager->getStore()->getCode();
                    if ($this->isCurrentCategory($category->getData('url_key'), $storeCode)) {
                        $url = $category->getUrl();
                    }
                }
            }
        }

        return $url;
    }

    /**
     * @param $pickupLocationId
     * @return DataObject
     */
    public function getLocationById($pickupLocationId)
    {
        return $this->pickupLocationFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('pickup_location_id', $pickupLocationId)
            ->getFirstItem();
    }

    /**
     * @param $urlKey
     * @param $storeCode
     * @return bool
     */
    public function isCurrentCategory($urlKey, $storeCode)
    {
        $urlKeyModified = str_replace("-", "_", $urlKey);

        if ($urlKeyModified === $storeCode) {
            return true;
        }

        return false;
    }
}
