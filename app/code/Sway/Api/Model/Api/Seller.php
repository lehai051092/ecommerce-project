<?php


namespace Sway\Api\Model\Api;


use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Webapi\Exception;
use Magento\Framework\Webapi\Response as ResponseConstraint;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Review\Model\ReviewFactory;
use Magento\Store\Model\StoreManagerInterface;
use Sway\Marketplace\Model\ResourceModel\SwaySellerFollower\CollectionFactory;
use Webkul\Marketplace\Model\SellerFactory;
use Magento\Customer\Model\CustomerFactory;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductFactory;

class Seller
{
    protected $storeManager;

    protected $resourceConnection;

    protected $response;

    protected $sellerFactory;

    protected $customerFactory;

    protected $swaySellerFollower;

    protected $productFactory;

    protected $reviewFactory;

    protected $request;

    protected $wkHelper;

    public function __construct(
        StoreManagerInterface $storeManager,
        ResourceConnection $resourceConnection,
        Response $response,
        SellerFactory $sellerFactory,
        CustomerFactory $customerFactory,
        CollectionFactory $swaySellerFollower,
        ProductFactory $productFactory,
        ReviewFactory $reviewFactory,
        \Magento\Framework\App\Request\Http $request,
        \Webkul\Marketplace\Helper\Data $wkHelper,
    ) {
        $this->storeManager = $storeManager;
        $this->resourceConnection = $resourceConnection;
        $this->response = $response;
        $this->sellerFactory = $sellerFactory;
        $this->customerFactory = $customerFactory;
        $this->swaySellerFollower = $swaySellerFollower;
        $this->productFactory = $productFactory;
        $this->reviewFactory = $reviewFactory;
        $this->request = $request;
        $this->wkHelper = $wkHelper;
    }

    /**
     * @inheritdoc
     */
    public function getAll()
    {
        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'message' => 'No data invalid',
        ];

        $sellerCollection = $this->sellerFactory->create()
            ->getCollection();

        if ($sellerCollection->getItems()) {
            $sellers = [];
            foreach ($sellerCollection->getItems() as $seller) {
                $seller = $seller->toArray();
                $customer = $this->customerFactory->create()->load($seller['seller_id']);
                $seller['name'] = $customer->getName();
                $seller['email'] = $customer->getEmail();
                $seller['website'] = $customer->getStore()->getWebsite()->getName();
                $sellerData = $this->wkHelper->getSellerCollectionObj($seller['seller_id'])->getData()[0] ?? [];
                $seller['logo_pic'] = (isset($sellerData['logo_pic']) && $sellerData['logo_pic'])
                    ? $this->wkHelper->getMediaUrl() . 'avatar/' . $sellerData['logo_pic']
                    : null;
                $sellers[] = $seller;
            }

            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $sellers
            ];
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * @inheritdoc
     */
    public function getById($seller_id)
    {
        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'message' => 'No data invalid',
        ];

        $seller = $this->sellerFactory->create()
            ->getCollection()
            ->addFieldToSelect('*')
            ->addFieldToFilter('store_id', 0)
            ->addFieldToFilter('seller_id', $seller_id)->getFirstItem();

        if ($seller->getId()) {
            $seller = $seller->toArray();
            $customer = $this->customerFactory->create()->load($seller['seller_id']);
            $seller['name'] = $customer->getName();
            $seller['email'] = $customer->getEmail();
            $seller['website'] = $customer->getStore()->getWebsite()->getName();
            $connection = $this->resourceConnection->getConnection();
            $query = "SELECT mageproduct_id FROM marketplace_product where seller_id = " .$seller_id;
            $results = $connection->fetchAll($query);
            $productIds = [];
            if(count($results)) {
                foreach ($results as $result) {
                    $productIds[]  = $result['mageproduct_id'];
                }
            }
            $totalRatingSummary = 0;
            $ratingSummary = 0;
            $totalReview = 0;
            $totalSold = 0;
            if(count($productIds)) {
                $collection = $this->productFactory->create();
                $collection->addFieldToFilter('entity_id', $productIds);
                $products = $collection->getItems();
                $countProduct = 0;
                foreach ($products as $product) {
                    $this->reviewFactory->create()->getEntitySummary($product, 1);
                    if ($product->getRatingSummary()->getRatingSummary()) {
                        $totalRatingSummary += $product->getRatingSummary()->getRatingSummary();
                        $countProduct ++;
                    }

                    if ($reviewCount = $this->reviewFactory->create()->getTotalReviews($product->getId(), true, 1)) {
                        $totalReview += $reviewCount;
                    }

                    $totalSoldQuery = 'SELECT number_sell as qty
                                FROM catalog_product_entity
                                WHERE entity_id IN ('.$product->getData('entity_id').')';
                    $result = $connection->fetchOne($totalSoldQuery);

                    $totalSold += $result ? : 0;
                }
                $count = $countProduct == 0 ? 1 : $countProduct;
                $ratingSummary = $totalRatingSummary / $count / 20;
            }

            $totalFollowerQuery = 'SELECT COUNT(*) FROM sway_seller_follower where seller_id = ' .$seller_id;
            $totalFollower = $connection->fetchOne($totalFollowerQuery);


            $seller['ratingSummary'] = $ratingSummary;
            $seller['totalReview'] = $totalReview;
            $seller['totalSold'] = $totalSold;
            $seller['totalFollower'] = $totalFollower;
            $seller['is_followed'] = null;

            $customerId = $this->request->getParam('customer_id');

            if ($customerId) {
                $sellerCollection = $this->swaySellerFollower->create()
                    ->addFieldToFilter('customer_id', $customerId)
                    ->addFieldToFilter('seller_id', $seller_id);

                $seller['is_followed'] = !!$sellerCollection->count();
            }

            $sellerData = $this->wkHelper->getSellerCollectionObj($seller['seller_id'])->getData()[0] ?? [];
            $seller['shop_title'] = $sellerData['shop_title'] ?? '';
            $seller['logo_pic'] = (isset($sellerData['logo_pic']) && $sellerData['logo_pic'])
                ? $this->wkHelper->getMediaUrl() . 'avatar/' . $sellerData['logo_pic']
                : null;
            $seller['banner_pic'] = (isset($sellerData['banner_pic']) && $sellerData['banner_pic'])
                ? $this->wkHelper->getMediaUrl() . 'avatar/' . $sellerData['banner_pic']
                : null;
            $seller['desciption'] = (isset($sellerData['company_description']) && $sellerData['company_description'])
                ? strip_tags($sellerData['company_description'])
                : '';

            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $seller
            ];
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * @inheritdoc
     */
    public function getFollowerById($customerId)
    {
        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'message' => 'No data invalid',
        ];

        $sellerCollection = $this->swaySellerFollower->create()
            ->addFieldToFilter('customer_id', $customerId);

        if ($sellerCollection->getItems()) {
            $sellers = [];
            foreach ($sellerCollection->getItems() as $seller) {
                $seller = $seller->toArray();
                $customer = $this->customerFactory->create()->load($seller['seller_id']);
                $seller['name'] = $customer->getName();
                $seller['email'] = $customer->getEmail();

                $sellerInfo = $this->wkHelper->getSellerInfo($seller['seller_id']);
                $seller['shop_title'] = $sellerInfo['shop_title'];

                $seller['logo_pic'] = $sellerInfo['logo_pic']
                    ? $this->wkHelper->getMediaUrl() . 'avatar/' . $sellerInfo['logo_pic']
                    : null;

                $connection = $this->resourceConnection->getConnection();
                $query = "SELECT mageproduct_id FROM marketplace_product where seller_id = " .$seller['seller_id'];
                $results = $connection->fetchAll($query);
                $productIds = [];
                if(count($results)) {
                    foreach ($results as $result) {
                        $productIds[]  = $result['mageproduct_id'];
                    }
                }
                $totalRatingSummary = 0;
                $totalReview = 0;
                $totalSold = 0;
                $ratingSummary= 0;
                if (!empty($productIds)) {
                    $collection = $this->productFactory->create();
                    $collection->addFieldToFilter('entity_id', $productIds);
                    $products = $collection->getItems();
                    $countProduct = 0;
                    foreach ($products as $product) {
                        $this->reviewFactory->create()->getEntitySummary($product, 1);
                        if ($product->getRatingSummary()->getRatingSummary()) {
                            $totalRatingSummary += $product->getRatingSummary()->getRatingSummary();
                            $countProduct++;
                        }

                        if ($reviewCount = $this->reviewFactory->create()->getTotalReviews($product->getId(), true, 1)) {
                            $totalReview += $reviewCount;
                        }

                        $totalSoldQuery = 'SELECT SUM(qty_ordered - qty_canceled - qty_refunded) as qty
                                FROM sales_order_item
                                WHERE product_id IN ('.$product->getData('entity_id').')';
                        $result = $connection->fetchOne($totalSoldQuery);

                        $totalSold += $result ? : 0;
                    }
                    $count = $countProduct == 0 ? 1 : $countProduct;
                    $ratingSummary = $totalRatingSummary / $count / 20;
                }
                $seller['ratingSummary'] = $ratingSummary;
                $seller['totalReview'] = $totalReview;
                $seller['totalSold'] = $totalSold;
                $sellers[] = $seller;
            }

            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $sellers
            ];
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }
}
