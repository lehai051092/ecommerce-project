<?php

namespace Sway\Marketplace\Helper;

use Magento\Catalog\Model\ResourceModel\Product;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollection;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\CustomerFactory;
use Magento\Customer\Model\SessionFactory;
use Magento\Directory\Model\Currency;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Set\CollectionFactory;
use Magento\Framework\App\Cache\ManagerFactory;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\Http\Context as HttpContext;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Filesystem\Driver\File;
use Magento\Framework\Locale\CurrencyInterface;
use Magento\Framework\Locale\FormatInterface;
use Magento\Framework\Module\Manager;
use Magento\Framework\ObjectManagerInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\BlockFactory;
use Magento\Indexer\Model\IndexerFactory;
use Magento\Store\Model\StoreManagerInterface;
use Magento\UrlRewrite\Model\UrlRewriteFactory;
use Sway\Marketplace\Model\ResourceModel\SwaySellerFollower\CollectionFactory as SellerFollowerCollectionFactory;
use Webkul\Marketplace\Logger\Logger;
use Webkul\Marketplace\Model\ControllersRepository;
use Webkul\Marketplace\Helper\Data as MarketplaceHelperData;
use Webkul\Marketplace\Model\ResourceModel\Product\CollectionFactory as MpProductCollection;
use Webkul\Marketplace\Model\ResourceModel\Feedback\CollectionFactory as MpFeedbackCollection;
use Webkul\Marketplace\Model\ResourceModel\Seller\CollectionFactory as SellerCollection;
use Webkul\Marketplace\Model\ResourceModel\VendorAttributeMapping\CollectionFactory as VendorMappingCollection;
use Webkul\Marketplace\Model\SaleperpartnerFactory as MpSalesPartner;
use Webkul\Marketplace\Model\Seller;

/**
 * Class Sway\Marketplace\Helper\Data
 */
class Data extends MarketplaceHelperData
{
    const AGENCY_CODE_MAPPING = 'marketplace/product_settings/agency_code_mapping';

    /**
     * @var SellerFollowerCollectionFactory
     */
    protected $sellerFollowerCollectionFactory;
    /**
     * @var \Magento\Eav\Model\Config
     */
    private $eavConfig;

    /**
     * @var \Magento\Customer\Api\CustomerRepositoryInterface
     */
    private $customerRepository;

    /**
     * @var Registry
     */
    private $coreRegistry;

    /**
     * @param CustomerRepositoryInterface $customerRepository
     * @param Config $eavConfig
     * @param SellerFollowerCollectionFactory $sellerFollowerCollectionFactory
     * @param Context $context
     * @param ObjectManagerInterface $objectManager
     * @param SessionFactory $customerSessionFactory
     * @param CollectionFactory $collectionFactory
     * @param HttpContext $httpContext
     * @param Product $product
     * @param StoreManagerInterface $storeManager
     * @param Currency $currency
     * @param CurrencyInterface $localeCurrency
     * @param ManagerFactory $cacheManagerFactory
     * @param BlockFactory $blockFactory
     * @param SellerCollection $sellerCollectionFactory
     * @param ProductCollection $productCollectionFactory
     * @param MpProductCollection $mpProductCollectionFactory
     * @param MpFeedbackCollection $mpFeedbackCollectionFactory
     * @param ResourceConnection $resource
     * @param FormatInterface $localeFormat
     * @param File $file
     * @param IndexerFactory $indexerFactory
     * @param Seller $marketplaceSeller
     * @param \Magento\Indexer\Model\Indexer\CollectionFactory $indexerCollectionFactory
     * @param CustomerFactory $customerModel
     * @param Visibility $visibility
     * @param ControllersRepository $controllersRepository
     * @param UrlRewriteFactory $urlRewriteFactory
     * @param Logger $logger
     * @param Registry $coreRegistry
     * @param VendorMappingCollection $mappingColl
     * @param MpSalesPartner|null $mpSalesPartner
     * @param Manager|null $moduleManager
     */
    public function __construct(
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
        \Magento\Eav\Model\Config                         $eavConfig,
        SellerFollowerCollectionFactory                   $sellerFollowerCollectionFactory,
        \Magento\Framework\App\Helper\Context             $context,
        \Magento\Framework\ObjectManagerInterface         $objectManager,
        \Magento\Customer\Model\SessionFactory            $customerSessionFactory,
        CollectionFactory                                 $collectionFactory,
        HttpContext                                       $httpContext,
        \Magento\Catalog\Model\ResourceModel\Product      $product,
        \Magento\Store\Model\StoreManagerInterface        $storeManager,
        \Magento\Directory\Model\Currency                 $currency,
        \Magento\Framework\Locale\CurrencyInterface       $localeCurrency,
        \Magento\Framework\App\Cache\ManagerFactory       $cacheManagerFactory,
        \Magento\Framework\View\Element\BlockFactory      $blockFactory,
        SellerCollection                                  $sellerCollectionFactory,
        ProductCollection                                 $productCollectionFactory,
        MpProductCollection                               $mpProductCollectionFactory,
        MpFeedbackCollection                              $mpFeedbackCollectionFactory,
        \Magento\Framework\App\ResourceConnection         $resource,
        \Magento\Framework\Locale\FormatInterface         $localeFormat,
        \Magento\Framework\Filesystem\Driver\File         $file,
        \Magento\Indexer\Model\IndexerFactory             $indexerFactory,
        \Webkul\Marketplace\Model\Seller                  $marketplaceSeller,
        \Magento\Indexer\Model\Indexer\CollectionFactory  $indexerCollectionFactory,
        \Magento\Customer\Model\CustomerFactory           $customerModel,
        Visibility                                        $visibility,
        ControllersRepository                             $controllersRepository,
        UrlRewriteFactory                                 $urlRewriteFactory,
        \Webkul\Marketplace\Logger\Logger                 $logger,
        Registry                                          $coreRegistry,
        VendorMappingCollection                           $mappingColl,
        MpSalesPartner                                    $mpSalesPartner = null,
        \Magento\Framework\Module\Manager                 $moduleManager = null
    )
    {
        $this->eavConfig = $eavConfig;
        $this->sellerFollowerCollectionFactory = $sellerFollowerCollectionFactory;
        $this->customerRepository = $customerRepository;
        $this->coreRegistry = $coreRegistry;

        parent::__construct(
            $context,
            $objectManager,
            $customerSessionFactory,
            $collectionFactory,
            $httpContext,
            $product,
            $storeManager,
            $currency,
            $localeCurrency,
            $cacheManagerFactory,
            $blockFactory,
            $sellerCollectionFactory,
            $productCollectionFactory,
            $mpProductCollectionFactory,
            $mpFeedbackCollectionFactory,
            $resource,
            $localeFormat,
            $file,
            $indexerFactory,
            $marketplaceSeller,
            $indexerCollectionFactory,
            $customerModel,
            $visibility,
            $controllersRepository,
            $urlRewriteFactory,
            $logger,
            $mpSalesPartner,
            $mappingColl,
            $moduleManager
        );
    }

    /**
     * @param $sellerId
     * @return \Sway\Marketplace\Model\ResourceModel\SwaySellerFollower\Collection
     */
    public function getFollowers($sellerId)
    {
        $collection = $this->sellerFollowerCollectionFactory
            ->create()
            ->addFieldToFilter('seller_id', $sellerId);

        return $collection;
    }

    /**
     * @param $attributeCode
     * @return array
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getAttributeOptions($attributeCode)
    {
        $attribute = $this->eavConfig->getAttribute('catalog_product', $attributeCode);

        return $attribute->getSource()->getAllOptions();
    }

    /**
     * @param string|int $agencyId
     * @return array|string
     */
    public function getAgencyCode($agencyId = false)
    {
        $agencyCodes = $this->scopeConfig->getValue(self::AGENCY_CODE_MAPPING);
        $agencyCodes = $agencyCodes ? json_decode($agencyCodes, true) : [];

        $result = [];
        foreach ($agencyCodes as $agencyCode) {
            $result[$agencyCode['agency']] = $agencyCode['agency_code'];
        }
        if ($agencyId && array_key_exists($agencyId, $result)) {
            return $result[$agencyId];
        }
        return "SW";
    }

    /**
     * @return string
     * @throws LocalizedException
     */
    public function getSkuPrefix()
    {
        try {
            $prefix = parent::getSkuPrefix() ?: '';
            $sellerId = $this->getCustomerId() ?: '';
            $agencyId = 0;
            if ($sellerId) {
                try {
                    $customer = $this->customerRepository->getById($sellerId);
                    $attribute = $customer->getCustomAttribute('agency_id');
                    $agencyId = $attribute ? $attribute->getValue() : 0;
                } catch (NoSuchEntityException $e) {
                }
            }
            $agencyCode = $agencyId ? $this->getAgencyCode($agencyId) : 0;

            return str_replace(['{{agency_code}}', '{{seller_id}}'], [$agencyCode, $sellerId], $prefix);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * GetSellerList is used to get the list of all the sellers
     *
     * @return array
     */
    public function getSellerList()
    {
        $sellerCollection = $this->getSellerCollection();
        $sellerList[] = ['value' => '', 'label' => __('Please Select')];
        $customerGridFlat = $this->getSellerCollection()->getTable('customer_grid_flat');
        $sellerCollection->getSelect()->join(
            $customerGridFlat . ' as cgf',
            'main_table.seller_id = cgf.entity_id',
            [
                'name' => 'name',
            ]
        );

        $product = $this->coreRegistry->registry('product');
        if ($product && $product->getData('agency_id')) {
            $customerEntity = $this->getSellerCollection()->getTable('customer_entity');
            $sellerCollection->getSelect()->join(
                $customerEntity . ' as ce',
                'main_table.seller_id = ce.entity_id',
            )->where('ce.agency_id = ' . $product->getData('agency_id'));
        }

        $sellerCollection->getSelect()->where('main_table.store_id = 0 AND main_table.is_seller = 1');

        foreach ($sellerCollection as $item) {
            $sellerList[] = ['value' => $item->getSellerId(), 'label' => $item->getName()];
        }

        return $sellerList;
    }
}
