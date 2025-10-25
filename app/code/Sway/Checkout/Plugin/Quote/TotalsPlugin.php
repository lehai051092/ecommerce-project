<?php
declare(strict_types=1);

namespace Sway\Checkout\Plugin\Quote;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\TotalsItemExtensionInterfaceFactory;
use Magento\Quote\Model\Cart\CartTotalRepository;
use Sway\Checkout\Helper\Data;
use Sway\VietnamLocation\Api\Data\VietnamLocationInterface;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory;
use Webkul\Marketplace\Helper\Data as WkHelper;

/**
 * Class Sway\Checkout\Plugin\Quote\TotalsPlugin
 */
class TotalsPlugin
{
    /**
     * @var TotalsItemExtensionInterfaceFactory
     */
    protected $totalsItemExtensionInterfaceFactory;

    /**
     * @var CartRepositoryInterface
     */
    private $cartRepository;

    /**
     * @var ProductRepositoryInterface
     */
    private $productRepository;

    /**
     * @var CollectionFactory
     */
    private $locationCollectionFactory;

    /**
     * @var array
     */
    private $firstLevelLocations;

    /**
     * @var array
     */
    private $cacheQuoteItemProduct = [];

    /**
     * @var \Sway\Checkout\Helper\Data
     */
    private $sayCheckoutHelper;
    /**
     * @var \Webkul\Marketplace\Helper\Data
     */
    private $marketPlaceHelper;

    protected $wkHelper;

    /**
     * TotalsPlugin constructor.
     *
     * @param \Webkul\Marketplace\Helper\Data $marketPlaceHelper
     * @param CollectionFactory $locationCollectionFactory
     * @param ProductRepositoryInterface $productRepository
     * @param CartRepositoryInterface $cartRepository
     * @param TotalsItemExtensionInterfaceFactory $totalsItemExtensionInterfaceFactory
     * @param Data $sayCheckoutHelper
     */
    public function __construct(
        \Webkul\Marketplace\Helper\Data     $marketPlaceHelper,
        CollectionFactory                   $locationCollectionFactory,
        ProductRepositoryInterface          $productRepository,
        CartRepositoryInterface             $cartRepository,
        TotalsItemExtensionInterfaceFactory $totalsItemExtensionInterfaceFactory,
        \Sway\Checkout\Helper\Data          $sayCheckoutHelper,
        WkHelper                            $wkHelper
    ) {
        $this->marketPlaceHelper = $marketPlaceHelper;
        $this->locationCollectionFactory = $locationCollectionFactory;
        $this->productRepository = $productRepository;
        $this->cartRepository = $cartRepository;
        $this->totalsItemExtensionInterfaceFactory = $totalsItemExtensionInterfaceFactory;
        $this->sayCheckoutHelper = $sayCheckoutHelper;
        $this->wkHelper = $wkHelper;
    }

    /**
     * @param CartTotalRepository $subject
     * @param \Closure $proceed
     * @param $cartId
     * @return mixed
     * @throws NoSuchEntityException
     */
    public function aroundGet(
        CartTotalRepository $subject,
        \Closure            $proceed,
                            $cartId
    ) {
        $result = $proceed($cartId);

        $quote = $this->cartRepository->getActive($cartId);
        /** @var \Magento\Quote\Model\Cart\Totals\Item $item */
        foreach ($result->getItems() as &$item) {
            $extensionAttributes = $item->getExtensionAttributes();
            if (!$extensionAttributes) {
                $extensionAttributes = $this->totalsItemExtensionInterfaceFactory->create();
            }

            $quoteItem = $quote->getItemById($item->getItemId());
            $location = $this->sayCheckoutHelper->getItemLocation($quoteItem);
            $quoteItem = $quote->getItemById($item->getItemId());
            $productObj = $this->productRepository->getById($quoteItem->getProduct()->getId());
            $storeName = '';
            $storeId = '';
            $storePickup = '';

            $seller = $this->sayCheckoutHelper->getSellerByProductId($productObj->getId());
            if ($seller) {
                $storeId = $seller->getId();
                $sellerInfor = $this->marketPlaceHelper->getSellerInfo($storeId);
                $storeName = $sellerInfor['shop_title'] ?? 'Sway';
                $storePickup = $this->sayCheckoutHelper->getMarketplaceUserDataByProductId($productObj->getId())->getData('store_pickup');
            }
            $productStorePickup = $quoteItem->getProduct()->getData('sway_dove_express_pickup_store');
            if ($productStorePickup) {
                $storePickup = $productStorePickup;
            }

            $extensionAttributes->setLocationName($location ? $location->getName() : null);
            $extensionAttributes->setLocationId($location ? $location->getId() : null);
            $extensionAttributes->setProvinceIds($this->getItemAllowedProvinceCodes($quoteItem));
            $extensionAttributes->setDistrictIds($this->getItemAllowedDistrictCodes($quoteItem));
            $extensionAttributes->setStoreName($storeName);
            $extensionAttributes->setStoreId($storeId);
            $extensionAttributes->setSelectedShippingAddressId((int)$quoteItem->getSelectedShippingAddressId());
            $extensionAttributes->setSelectedBillingAddressId((int)$quoteItem->getSelectedBillingAddressId());
            $extensionAttributes->setSelectedShippingMethod($quoteItem->getSelectedShippingMethod());
            $extensionAttributes->setSelectedShippingCarrierCode($quoteItem->getSelectedShippingCarrierCode());
            $extensionAttributes->setSwayDoveExpressPickupStore($storePickup);
            $extensionAttributes->setSwayAllowShippingMethods($quoteItem->getProduct()->getData('sway_allow_shipping_methods'));

            // Shop url
            $shopUrl = $sellerInfor['shop_url'] ?? '';
            $extensionAttributes->setShopUrl($this->wkHelper->getRewriteUrl('marketplace/seller/profile/shop/' . $shopUrl));

            $item->setExtensionAttributes($extensionAttributes);
        }

        return $result;
    }

    /**
     * @param \Magento\Quote\Model\Quote\Item $quoteItem
     * @return array
     * @throws NoSuchEntityException
     */
    protected function getQuoteItemProduct($quoteItem)
    {
        if (!isset($this->cacheQuoteItemProduct[$quoteItem->getItemId()])) {
            $productObj = $this->productRepository->getById($quoteItem->getProduct()->getId());
            $this->cacheQuoteItemProduct[$quoteItem->getItemId()] = $productObj;
        }

        return $this->cacheQuoteItemProduct[$quoteItem->getItemId()];
    }

    /**
     * @param \Magento\Quote\Model\Quote\Item $quoteItem
     * @return array
     * @throws NoSuchEntityException
     */
    protected function getItemAllowedProvinceCodes($quoteItem)
    {
        return array_merge($this->getItemProvinceCodes($quoteItem), $this->getProvinceCodeOfItemDistrict($quoteItem));
    }

    /**
     * @param \Magento\Quote\Model\Quote\Item $quoteItem
     * @return array
     * @throws NoSuchEntityException
     */
    protected function getItemAllowedDistrictCodes($quoteItem)
    {
        return array_merge($this->getItemDistrictCodes($quoteItem), []);
    }

    /**
     * @param \Magento\Quote\Model\Quote\Item $quoteItem
     * @return array
     * @throws NoSuchEntityException
     */
    private function getProvinceCodeOfItemDistrict($quoteItem)
    {
        $productObj = $this->getQuoteItemProduct($quoteItem);
        $locationsIds = $productObj->getData('sway_vietnam_location');
        if (!is_array($locationsIds)) {
            return [];
        }
        $provinces = $this->locationCollectionFactory->create()
            ->addFieldToFilter(VietnamLocationInterface::TYPE, 'province')
            ->addFieldToFilter(VietnamLocationInterface::VIETNAMLOCATION_ID, ['in' => $locationsIds]);

        $result = [];
        foreach ($provinces as $province) {
            $result[] = $province->getCode();
        }

        return $result;
    }

    /**
     * @param \Magento\Quote\Model\Quote\Item $quoteItem
     * @return array
     * @throws NoSuchEntityException
     */
    private function getItemProvinceCodes($quoteItem)
    {
        $productObj = $this->getQuoteItemProduct($quoteItem);
        $locationsIds = $productObj->getData('sway_vietnam_location');
        if (!is_array($locationsIds)) {
            return [];
        }
        $districts = $this->locationCollectionFactory->create()
            ->addFieldToFilter(VietnamLocationInterface::TYPE, 'district')
            ->addFieldToFilter(VietnamLocationInterface::VIETNAMLOCATION_ID, ['in' => $locationsIds]);

        $provinceCodes = [];
        foreach ($districts as $district) {
            $provinceCodes[] = $district->getProvinceCode();
        }

        return $provinceCodes;
    }

    /**
     * @param \Magento\Quote\Model\Quote\Item $quoteItem
     * @return array
     * @throws NoSuchEntityException
     */
    private function getItemDistrictCodes($quoteItem)
    {
        $productObj = $this->getQuoteItemProduct($quoteItem);
        $locationsIds = $productObj->getData('sway_vietnam_location');
        if (!is_array($locationsIds)) {
            return [];
        }
        $districts = $this->locationCollectionFactory->create()
            ->addFieldToFilter(VietnamLocationInterface::TYPE, 'district')
            ->addFieldToFilter(VietnamLocationInterface::VIETNAMLOCATION_ID, ['in' => $locationsIds]);

        $result = [];
        foreach ($districts as $district) {
            $result[] = $district->getCode();
        }

        return $result;
    }

    /**
     * @param \Magento\Quote\Model\Cart\Totals\Item $item
     * @return \Sway\VietnamLocation\Model\VietnamLocation
     * @throws NoSuchEntityException
     */
    private function getItemLocation($quoteItem)
    {
        $this->getFirstLevelLocations();

        $productObj = $this->getQuoteItemProduct($quoteItem);
        $location = false;
        $locationsIds = $productObj->getData('sway_vietnam_location');
        if (is_array($locationsIds)) {
            foreach ($locationsIds as $productLocation) {
                if (in_array($productLocation, array_keys($this->firstLevelLocations))) {
                    $location = $this->firstLevelLocations[$productLocation];
                    break;
                }
            }
        }
        return $location;
    }

    /**
     * @return array
     */
    private function getFirstLevelLocations()
    {
        if (!$this->firstLevelLocations) {
            $locations = $this->locationCollectionFactory->create()
                ->addFieldToFilter(VietnamLocationInterface::PARENT_ID, '1');

            $result = [];
            foreach ($locations as $location) {
                $result[$location->getId()] = $location;
            }

            $this->firstLevelLocations = $result;
        }
        return $this->firstLevelLocations;
    }
}
