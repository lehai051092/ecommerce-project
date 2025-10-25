<?php
declare(strict_types=1);

namespace Sway\Checkout\Helper;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\NoSuchEntityException;
use Sway\VietnamLocation\Api\Data\VietnamLocationInterface;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory;
use Webkul\Marketplace\Model\ResourceModel\Seller\Collection;

/**
 * Class Sway\Checkout\Helper\Data
 */
class Data extends AbstractHelper
{
    /**
     * @var CollectionFactory
     */
    private $collectionFactory;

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
    private $cacheQuoteItemProduct;

    /**
     * @var ProductRepositoryInterface
     */
    private $productRepository;

    /**
     * @var \Webkul\Marketplace\Helper\Data
     */
    private $marketPlaceHelper;

    /**
     * @var CustomerRepositoryInterface
     */
    private $customerRepository;

    /**
     * @param \Webkul\Marketplace\Helper\Data $marketPlaceHelper
     * @param CustomerRepositoryInterface $customerRepository
     * @param ProductRepositoryInterface $productRepository
     * @param CollectionFactory $locationCollectionFactory
     * @param CollectionFactory $collectionFactory
     * @param Context $context
     */
    public function __construct(
        \Webkul\Marketplace\Helper\Data $marketPlaceHelper,
        CustomerRepositoryInterface $customerRepository,
        ProductRepositoryInterface $productRepository,
        CollectionFactory $locationCollectionFactory,
        CollectionFactory $collectionFactory,
        Context           $context
    ) {
        $this->customerRepository = $customerRepository;
        $this->marketPlaceHelper = $marketPlaceHelper;
        $this->productRepository = $productRepository;
        $this->locationCollectionFactory = $locationCollectionFactory;
        $this->collectionFactory = $collectionFactory;
        parent::__construct($context);
    }

    /**
     * @param  string $code
     * @return DataObject
     */
    public function getCityNameByCode($code)
    {
        return $this->collectionFactory->create()->addFieldToFilter('code', $code)
            ->addFieldToFilter('type', 'province')->getFirstItem();
    }

    /**
     * @param \Magento\Quote\Model\Cart\Totals\Item $item
     * @return \Sway\VietnamLocation\Model\VietnamLocation
     * @throws NoSuchEntityException
     */
    public function getItemLocation($quoteItem)
    {
        $this->getFirstLevelLocations();

        /** @var \Magento\Catalog\Model\Product $productObj */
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
     * @return array
     */
    private function getFirstLevelLocations()
    {
        if (!$this->firstLevelLocations) {
            $locations = $this->locationCollectionFactory->create()
                ->addFieldToFilter(
                    VietnamLocationInterface::TYPE,
                    VietnamLocationInterface::LOCATION_TYPE_PROVINCE
                );
            $result = [];
            foreach ($locations as $location) {
                $result[$location->getId()] = $location;
            }

            $this->firstLevelLocations = $result;
        }
        return $this->firstLevelLocations;
    }

    /**
     * @param $productId
     * @return DataObject
     */
    public function getMarketplaceUserDataByProductId($productId)
    {
        $sellerId = $this->marketPlaceHelper->getSellerIdByProductId($productId);
        return $this->marketPlaceHelper->getSellerDataBySellerId($sellerId)->getFirstItem();
    }

    /**
     * @param  $productId
     * @return false|\Magento\Customer\Api\Data\CustomerInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getSellerByProductId($productId)
    {
        try {
            $sellerId = $this->marketPlaceHelper->getSellerIdByProductId($productId);
            if ($sellerId) {
                return $this->customerRepository->getById($sellerId);
            }
        } catch (NoSuchEntityException $e) {
            return false;
        }

        return false;
    }
}
