<?php
declare(strict_types=1);

namespace Sway\Checkout\Helper;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product\Option;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Quote\Api\Data\TotalsItemExtensionInterfaceFactory;
use Magento\SalesRule\Model\ResourceModel\Rule\Collection;
use Magento\SalesRule\Model\Utility;
use Sway\Checkout\Api\MultiShippingInformationManagementInterface;
use Sway\DoveExpressShipping\Helper\DoveExpressCheckPriceConfig;
use Sway\DoveExpressShipping\Model\Rest\Common\CustomerBasedPricingHandler;
use Sway\SplitOrder\Model\QuoteHandler;
use Sway\VietnamLocation\Api\Data\VietnamLocationInterface;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory;
use Ninja\CouponList\Helper\Data as NinjaHelper;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory as RuleCollectionFactory;
use Webkul\Marketplace\Helper\Data as WkHelper;

class Checkout extends AbstractHelper
{
    /**
     * @var TotalsItemExtensionInterfaceFactory
     */
    protected $totalsItemExtensionInterfaceFactory;

    /**
     * @var ProductRepositoryInterface
     */
    private $productRepository;

    /**
     * @var CollectionFactory
     */
    private$locationCollectionFactory;

    /**
     * @var array
     */
    private $cacheQuoteItemProduct = [];

    /**
     * @var NinjaHelper
     */
    protected $ninjaHelper;

    /**
     * @var Utility
     */
    protected $utility;

    /**
     * @var RuleCollectionFactory
     */
    protected $ruleCollectionFactory;

    /**
     * @var QuoteHandler
     */
    protected $quoteHandler;

    /**
     * @var WkHelper
     */
    protected $wkHelper;

    /**
     * @var DoveExpressCheckPriceConfig
     */
    protected $checkPriceConfig;

    /**
     * @var CustomerBasedPricingHandler
     */
    protected $customerBasedPricingHandler;

    /**
     * @var Option
     */
    protected $productOption;

    /**
     * @var CustomerRepositoryInterface
     */
    protected $customerRepository;

    /**
     * TotalsPlugin constructor.
     *
     * @param CollectionFactory $locationCollectionFactory
     * @param ProductRepositoryInterface $productRepository
     * @param TotalsItemExtensionInterfaceFactory $totalsItemExtensionInterfaceFactory
     * @param NinjaHelper $ninjaHelper
     * @param Utility $utility
     * @param RuleCollectionFactory $ruleCollectionFactory
     * @param QuoteHandler $quoteHandler
     * @param WkHelper $wkHelper
     * @param DoveExpressCheckPriceConfig $checkPriceConfig
     * @param CustomerBasedPricingHandler $customerBasedPricingHandler
     * @param Option $productOption
     * @param CustomerRepositoryInterface $customerRepository
     * @param Context $context
     */
    public function __construct(
        CollectionFactory $locationCollectionFactory,
        ProductRepositoryInterface $productRepository,
        TotalsItemExtensionInterfaceFactory $totalsItemExtensionInterfaceFactory,
        NinjaHelper $ninjaHelper,
        Utility $utility,
        RuleCollectionFactory $ruleCollectionFactory,
        QuoteHandler $quoteHandler,
        WkHelper $wkHelper,
        DoveExpressCheckPriceConfig $checkPriceConfig,
        CustomerBasedPricingHandler $customerBasedPricingHandler,
        Option $productOption,
        CustomerRepositoryInterface $customerRepository,
        Context $context
    ) {
        $this->locationCollectionFactory = $locationCollectionFactory;
        $this->productRepository = $productRepository;
        $this->totalsItemExtensionInterfaceFactory = $totalsItemExtensionInterfaceFactory;
        $this->ninjaHelper = $ninjaHelper;
        $this->utility = $utility;
        $this->ruleCollectionFactory = $ruleCollectionFactory;
        $this->quoteHandler = $quoteHandler;
        $this->wkHelper = $wkHelper;
        $this->checkPriceConfig = $checkPriceConfig;
        $this->customerBasedPricingHandler = $customerBasedPricingHandler;
        $this->productOption = $productOption;
        $this->customerRepository = $customerRepository;
        parent::__construct($context);
    }

    /**
     * @param  \Magento\Quote\Model\Quote\Item $quoteItem
     * @return array
     * @throws NoSuchEntityException
     */
    public function getItemAllowedProvinceCodes($quoteItem)
    {
        return array_merge($this->getItemProvinceCodes($quoteItem), $this->getProvinceCodeOfItemDistrict($quoteItem));
    }

    /**
     * @param  \Magento\Quote\Model\Quote\Item $quoteItem
     * @return array
     * @throws NoSuchEntityException
     */
    public function getItemAllowedDistrictCodes($quoteItem)
    {
        return array_merge($this->getItemDistrictCodes($quoteItem), []);
    }

    /**
     * @param  \Magento\Quote\Model\Quote\Item $quoteItem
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
     * @param  \Magento\Quote\Model\Quote\Item $quoteItem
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
     * @param  \Magento\Quote\Model\Quote\Item $quoteItem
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
     * Get rules collection for current object state.
     *
     * @return Collection
     * @throws NoSuchEntityException
     */
    public function getRulesCollection($customerId)
    {
        try {
            $websiteId = $this->ninjaHelper->getWebsiteId();
            $customer = $this->customerRepository->getById($customerId);
            $customerGroupId = $customer->getGroupId();
        } catch (NoSuchEntityException|LocalizedException) {
            throw new NoSuchEntityException();
        }

        return $this->ruleCollectionFactory->create()
            ->addWebsiteGroupDateFilter($websiteId, $customerGroupId)
            ->addAllowedSalesRulesFilter()
            ->addFieldToFilter('coupon_type', ['neq' => '1'])
            ->addFieldToFilter('is_visible_in_list', ['eq' => '1']);
    }

    /**
     * @param $rule
     * @param $address
     * @return bool
     */
    public function canProcessRule($rule, $address)
    {
        return $this->utility->canProcessRule($rule, $address);
    }

    /**
     * @param $quote
     * @return array
     * @throws LocalizedException
     */
    public function getListOrdersInQuote($quote)
    {
        $ordersInQuote = [];
        $normalizeQuotes = $this->quoteHandler->normalizeQuotes($quote);
        foreach ($normalizeQuotes as $key => $normalizeQuote) {
            foreach ($normalizeQuote as $item) {
                $item->setData("qty",(int)($item->getQty() ?? 0));
                $product = $item->getProduct();
                $productData = $product->toArray();
                $ordersInQuote[$key][] = $item->getData();
                foreach ($ordersInQuote[$key] as $index => $value) {
                    if ($product->getId() == $ordersInQuote[$key][$index]['product_id']) {
                        $sellerId = $this->wkHelper->getSellerIdByProductId($product->getId());
                        $seller = $this->wkHelper->getSellerInfo($sellerId);

                        // add product data
                        $ordersInQuote[$key][$index]['product'] = $productData;
                        if ($product->getData('has_options') && $product->getData('required_options')) {
                            foreach ($product->getOptions() as $option) {
                                foreach ($option->getValues() as $indexOption => $value) {
                                    $ordersInQuote[$key][$index]['product_custom_options'][$indexOption] = $value->getData();
                                }
                            }
                        }

                        // add seller info
                        $ordersInQuote[$key][$index]['seller'] = $seller;
                        $ordersInQuote[$key][$index]['seller']['seller_id'] = $sellerId;

                        // add shipping methods
                        $ordersInQuote[$key][$index]['shippingMethods'] = $this->getListShippingMethods($item, $this->checkPriceConfig->getShippingMethodsDefault($quote));
                    }
                }
            }
        }

        return $ordersInQuote;
    }

    /**
     * @param $quoteItem
     * @param $listShippingMethodsDefault
     * @return array
     * @throws LocalizedException
     */
    public function getListShippingMethods($quoteItem, $listShippingMethodsDefault)
    {
        $listShippingMethods = [];

        if ($quoteItem->getData('sway_dove_express_pickup_store') != 0) {
            $swayDoveExpressPickupStore = $quoteItem->getData('sway_dove_express_pickup_store');
        } elseif ($quoteItem->getProduct()->getData('sway_dove_express_pickup_store')) {
            $swayDoveExpressPickupStore = $quoteItem->getProduct()->getData('sway_dove_express_pickup_store');
        } else {
            $sellerId = $this->wkHelper->getSellerIdByProductId($quoteItem->getProduct()->getId());
            $seller = $this->wkHelper->getSellerDataBySellerId($sellerId)->getLastItem();
            $swayDoveExpressPickupStore = $seller->getData('store_pickup');
        }
        $selectedShippingAddressId = $quoteItem->getData('selected_shipping_address_id');
        if ($selectedShippingAddressId && $swayDoveExpressPickupStore && count($listShippingMethodsDefault) > 0) {
            $listShippingMethods = $this->customerBasedPricingHandler->calculatePriceForCustomer([
                'selectedShippingAddressId' => $selectedShippingAddressId,
                'swayDoveExpressPickupStore' => $swayDoveExpressPickupStore,
                'quoteItem' => $quoteItem,
                'rates' => $listShippingMethodsDefault
            ]);

            $quoteItem->setData('sway_dove_express_pickup_store', $swayDoveExpressPickupStore);
            $quoteItem->setData('sway_allow_shipping_methods_rates', json_encode($listShippingMethods));
            $quoteItem->save();
        }

        return  ($listShippingMethods === $listShippingMethodsDefault) ? [] : $listShippingMethods;
    }
}
