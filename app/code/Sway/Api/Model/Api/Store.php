<?php


namespace Sway\Api\Model\Api;

use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Framework\Webapi\Response as ResponseConstraint;
use Magento\Framework\Webapi\Exception;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Store\Model\StoreRepository;
use Magento\Review\Model\ReviewFactory;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryFactory;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductFactory;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderFactory;

class Store
{
    protected $resourceConnection;

    protected $response;

    protected $storeRepository;

    protected $categoryFactory;

    protected $productFactory;

    protected $storeManager;

    protected $request;

    protected $reviewFactory;

    protected $orderFactory;

    public function __construct(
        ResourceConnection $resourceConnection,
        Response $response,
        StoreRepository $storeRepository,
        CategoryFactory $categoryFactory,
        ProductFactory $productFactory,
        StoreManagerInterface $storeManager,
        Request $request,
        ReviewFactory $reviewFactory,
        OrderFactory $orderFactory
    )
    {
        $this->resourceConnection = $resourceConnection;
        $this->response = $response;
        $this->storeRepository = $storeRepository;
        $this->categoryFactory = $categoryFactory;
        $this->productFactory = $productFactory;
        $this->storeManager = $storeManager;
        $this->request = $request;
        $this->reviewFactory = $reviewFactory;
        $this->orderFactory = $orderFactory;
    }


    /**
     * @inheritdoc
     */
    public function getCategoriesByStoreId($store_id)
    {
        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'message' => 'No data invalid',
        ];

        $page = ($this->request->getParam('page'))? $this->request->getParam('page') : 1;
        $pageSize = ($this->request->getParam('limit'))? $this->request->getParam('limit') : 10;

        $categories = $this->categoryFactory->create()
            ->addAttributeToSelect('*')
            ->setStore($store_id)
            ->setPageSize($pageSize)
            ->setCurPage($page);

        if ($categories) {
            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $categories->toArray()
            ];
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * @inheritdoc
     */
    public function getProductBySellerId($seller_id)
    {
        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'message' => 'No data invalid',
        ];

        $connection = $this->resourceConnection->getConnection();
        $query = "SELECT mageproduct_id FROM marketplace_product where seller_id = " . $seller_id;
        $results = $connection->fetchAll($query);
        $productIds = [];
        if (count($results)) {
            foreach ($results as $result) {
                $productIds[] = $result['mageproduct_id'];
            }
        }

        $productCollections = $this->productFactory->create()
            ->addAttributeToSelect('*')
            ->addFieldToFilter(
                [
                    ['attribute' => 'entity_id', 'like in' => $productIds]
                ]
            );

        if ($productCollections) {
            foreach ($productCollections as $key => $product) {
                $categoryIds = $product->getCategoryIds();
                $productData[$key] = $product->toArray();
                $categories = $this->categoryFactory->create()
                    ->addAttributeToSelect('*')
                    ->addIdFilter($categoryIds);

                if ($categories) {
                    foreach ($categories as $category) {
                        $productData[$key]['categories'][$category->getId()] = $category->getName();
                    }
                }
            }
        }

        if ($productData) {
            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $productData
            ];
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * @inheritdoc
     */
    public function getStoreReports($seller_id)
    {
        $connection = $this->resourceConnection->getConnection();
        $query = "SELECT mageproduct_id FROM marketplace_product where seller_id = " .$seller_id;
        $results = $connection->fetchAll($query);
        $productIds = [];
        if(count($results)) {
            foreach ($results as $result) {
                $productIds[]  = $result['mageproduct_id'];
            }
        }

        $collection = $this->productFactory->create();
        $collection->addFieldToFilter('entity_id', $productIds);
        $products = $collection->getItems();


        $totalRatingSummary = 0;
        $totalReview = 0;
        $totalSold = 0;
        foreach ($products as $product) {
            $this->reviewFactory->create()->getEntitySummary($product, 1);
            if ($product->getRatingSummary()->getRatingSummary()) {
                $totalRatingSummary += $product->getRatingSummary()->getRatingSummary();
            }

            if ($reviewCount = $this->reviewFactory->create()->getTotalReviews($product->getId(), false, 1)) {
                $totalReview += $reviewCount;
            }

            $totalSoldQuery = 'SELECT SUM(qty_ordered - qty_canceled - qty_refunded) as qty
                                FROM sales_order_item
                                WHERE product_id IN ('.$product->getData('entity_id').')';
            $result = $connection->fetchOne($totalSoldQuery);

            $totalSold += $result ? : 0;
        }
        $ratingSummary = $totalRatingSummary / count($products) / 20;
        $productData['ratingSummary'] = $ratingSummary;
        $productData['totalReview'] = $totalReview;
        $productData['totalSold'] = $totalSold;

        $data = [
            'status' => ResponseConstraint::HTTP_OK,
            'data' => $productData,
        ];

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }
}
