<?php
declare(strict_types=1);

namespace Sway\PageBuilder\Model;

use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

class PromotionProducts
{
    /**
     * @var CustomerSession
     */
    private $customerSession;

    /**
     * @var CollectionFactory
     */
    private $productCollectionFactory;

    /**
     * PromotionProducts constructor.
     * @param CustomerSession $customerSession
     * @param CollectionFactory $productCollectionFactory
     */
    public function __construct(
        CustomerSession $customerSession,
        CollectionFactory $productCollectionFactory
    ) {
        $this->customerSession = $customerSession;
        $this->productCollectionFactory = $productCollectionFactory;
    }

    /**
     * @param $storeId
     * @param $productCount
     * @return CollectionFactory
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function getPromotionProductsCollection($storeId, $productCount)
    {
        $customerGroupId = $this->customerSession->getCustomerGroupId();

        $collection = $this->productCollectionFactory->create();
        $collection->addAttributeToSelect('*')
            ->addStoreFilter($storeId)
            ->getSelect()->join('catalog_product_index_price as price_index', 'e.entity_id = price_index.entity_id');
        $collection->addPriceData($customerGroupId, $storeId)
            ->getSelect()
            ->where('price_index.final_price < price_index.price');

        $productIds = $collection->getAllIds();
        shuffle($productIds);
        $randomProductIds = array_slice($productIds, 0, $productCount);
        $randomProductCollection = $this->productCollectionFactory->create();
        $randomProductCollection
            ->addAttributeToSelect('*')
            ->addIdFilter($randomProductIds)
            ->setPageSize($productCount);

        return $randomProductCollection;
    }
}
