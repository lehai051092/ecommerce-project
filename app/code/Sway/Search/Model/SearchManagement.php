<?php

namespace Sway\Search\Model;

use Magento\Framework\App\ResourceConnection;
use Magento\Search\Model\ResourceModel\Query\CollectionFactory as QueryCollectionFactory;
use mysql_xdevapi\Exception;
use Sway\Catalog\Helper\Catalog;
use Sway\Catalog\Model\Product\ProductBestSellers;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Sway\Api\Helper\Data;

class SearchManagement implements \Sway\Search\Api\SearchManagementInterface
{
    /**
     * @var Catalog
     */
    protected $catalogHelper;

    /**
     * @var ProductBestSellers
     */
    protected $productBestSellers;

    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var CollectionFactory
     */
    protected $productCollectionFactory;

    /**
     * @var Data
     */
    protected $helperData;
    /**
     * @var QueryCollectionFactory
     */
    protected $queryFactory;
    /**
     * @var ResourceConnection
     */
    protected $resourceConnection;

    /**
     * @param Catalog $catalogHelper
     * @param ProductBestSellers $productBestSellers
     * @param StoreManagerInterface $storeManager
     * @param CollectionFactory $productCollectionFactory
     * @param Data $helperData
     * @param QueryCollectionFactory $queryFactory
     * @param ResourceConnection $resourceConnection
     */
    public function __construct(
        Catalog $catalogHelper,
        ProductBestSellers $productBestSellers,
        StoreManagerInterface $storeManager,
        CollectionFactory $productCollectionFactory,
        Data $helperData,
        QueryCollectionFactory     $queryFactory,
        ResourceConnection $resourceConnection
    ) {
        $this->catalogHelper = $catalogHelper;
        $this->productBestSellers = $productBestSellers;
        $this->storeManager = $storeManager;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->helperData = $helperData;
        $this->queryFactory = $queryFactory;
        $this->resourceConnection = $resourceConnection;
    }

    /**
     * @return array
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getHotKeyword()
    {
        $storeId = $this->storeManager->getStore()->getId();

        $period = $this->catalogHelper->getPeriodHotkeysBestSellers();
        $hotkeysCount = 10;
        $hotKeywords = $this->productBestSellers->getProductBestSellersCollection($storeId, $period, $hotkeysCount)
            ->toArray();

        $result = [];

        if ($this->helperData->getGeneralConfig('is_show_hot_product')) {
            foreach ($hotKeywords as $keyword) {
                $result[] = [
                    'id' => $keyword['entity_id'],
                    'name' => $keyword['name']
                ];
            }
        }

        return $result;
    }

    /**
     * @param int $customerId
     * @return string[]
     */
    public function getHistory($customerId)
    {
        $result = [];
        $queryCollection = $this->queryFactory->create();
        $queryCollection->addFieldToSelect(['query_id','query_text']);
        $queryCollection->addFieldToFilter("customer_id",$customerId);
        $queryCollection->getSelect()->order('query_id DESC')->limit(5);
        foreach ($queryCollection as $query) {
            $result[] = $query['query_text'];
        }
        return $result;
    }

    /**
     * @param int $customerId
     * @return bool
     */
    public function deleteHistory($customerId)
    {
        $connection = $this->resourceConnection->getConnection();
        $queryTable = $connection->getTableName("search_query");
        $whereConditions = [
            $connection->quoteInto('customer_id = ?', $customerId),
        ];
        try {
            $connection->delete($queryTable, $whereConditions);
            return true;
        }catch (\Exception $e) {
            return false;
        }
    }

    /**
     * {@inheritdoc}
     */
    public function searchProducts()
    {
        // TODO: Confirm need to override?
        $collection = $this->productCollectionFactory->create();
        $collection->addAttributeToSelect('*');
        $collection->setPageSize(5); // fetching only 3 products

        return $collection->toArray();
    }
}
