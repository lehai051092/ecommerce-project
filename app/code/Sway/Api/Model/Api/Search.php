<?php

namespace Sway\Api\Model\Api;

use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductFactory;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Webapi\Exception;
use Magento\Framework\Webapi\Response as ResponseConstraint;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Search\Model\QueryFactory;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryFactory;
use Magento\Sales\Model\ResourceModel\Report\Bestsellers\CollectionFactory as BestSellersCollectionFactory;
use Sway\DoveExpressShipping\Helper\DoveExpressConfig;
use Sway\PageBuilder\Model\ResourceModel\IPV4\CollectionFactory as IPV4CollectionFactory;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory as VietnamLocationCollectionFactory;

class Search implements \Sway\Api\Search\SearchInterface
{
    protected $resourceConnection;

    protected $response;

    protected $productFactory;

    protected $request;

    protected $queryFactory;

    protected $categoryCollection;

    protected $bestSellersCollectionFactory;

    protected $doveExpressConfig;

    protected $iPV4CollectionFactory;

    protected $vietnamLocationCollectionFactory;

    public function __construct(
        ResourceConnection $resourceConnection,
        Response $response,
        ProductFactory $productFactory,
        QueryFactory $queryFactory,
        Request $request,
        CategoryFactory $categoryCollection,
        BestSellersCollectionFactory $bestSellersCollectionFactory,
        DoveExpressConfig $doveExpressConfig,
        IPV4CollectionFactory $iPV4CollectionFactory,
        VietnamLocationCollectionFactory $vietnamLocationCollectionFactory
    ) {
        $this->resourceConnection = $resourceConnection;
        $this->response = $response;
        $this->productFactory = $productFactory;
        $this->request = $request;
        $this->queryFactory = $queryFactory;
        $this->categoryCollection = $categoryCollection;
        $this->bestSellersCollectionFactory = $bestSellersCollectionFactory;
        $this->doveExpressConfig = $doveExpressConfig;
        $this->iPV4CollectionFactory = $iPV4CollectionFactory;
        $this->vietnamLocationCollectionFactory = $vietnamLocationCollectionFactory;
    }

    /**
     * @return int|Response\Renderer\Json|null
     */
    public function search()
    {
        $params = $this->request->getParams();
        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'message' => 'No data invalid',
        ];
        if ($params['q']) {
            $result = [];
            $productCollections = $this->prepareCollection($params);

            if($productCollections) {
                foreach ($productCollections as $key => $product) {
                    $categoryIds = $product->getCategoryIds();
                    $result[$key] = $product->toArray();
                    $categories = $this->categoryCollection->create()
                        ->addAttributeToSelect('*')
                        ->addIdFilter($categoryIds);

                    if($categories) {
                        foreach ($categories as $category) {
                            $result[$key]['categories'][$category->getId()] = $category->getName();
                        }
                    }
                }
            }

            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $result
            ];
        }
        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * @param int $customerId
     * @return mixed
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function searchAdvanced(int $customerId)
    {
        $params = $this->request->getParams();
        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'message' => 'No data invalid',
        ];
        $query = $this->queryFactory->get();
        $query->setStoreId(1);
        $query->setCustomerId($customerId);
        $queryText = $query->getQueryText();
        if ($params['q'] && $queryText) {
            $result = [];
            $productCollections = $this->prepareCollection($params);

            if($productCollections) {
                foreach ($productCollections as $key => $product) {
                    $categoryIds = $product->getCategoryIds();
                    $result[$key] = $product->toArray();
                    $categories = $this->categoryCollection->create()
                        ->addAttributeToSelect('*')
                        ->addIdFilter($categoryIds);

                    if($categories) {
                        foreach ($categories as $category) {
                            $result[$key]['categories'][$category->getId()] = $category->getName();
                        }
                    }
                }
            }

            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $result
            ];

            $query->saveIncrementalPopularity();
        }
        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * @param $params
     * @return \Magento\Catalog\Model\ResourceModel\Product\Collection|\Magento\Framework\Data\Collection\AbstractDb
     */
    public function prepareCollection($params)
    {
        $limit = array_key_exists("limit", $params) && is_numeric($params['limit']) ? $params['limit'] : 10;
        $pageSize = array_key_exists("p", $params) && is_numeric($params['p']) ? $params['p'] : 1;
        if (array_key_exists("q", $params)) {
            $condition[] = ['like' => '%' . trim($params['q']) . '%'];
            $detectParams = explode(' ', $params['q']);
            foreach ($detectParams as $detectParam) {
                $condition[] = ['like' => '%' . trim($detectParam) . '%'];
            }
        }

        $categoryId = isset($params['categoryId']) && $params['categoryId'] ? $params['categoryId'] : null;
        $shippingMethods = isset($params['shippingMethod']) && $params['shippingMethod'] ? $params['shippingMethod'] : null;
        $priceSort = isset($params['priceSort']) && $params['priceSort'] ? $params['priceSort'] : null;
        $star = isset($params['ratingStar']) && $params['ratingStar'] ? $params['ratingStar'] : null;
        $bestSeller = isset($params['bestSeller']) && $params['bestSeller'] ? $params['bestSeller'] : null;
        $createdAt = isset($params['createdAt']) && $params['createdAt'] ? $params['createdAt'] : null;
        $nearYou = isset($params['nearYou']) && $params['nearYou'] ? $params['nearYou'] : null;


        if ($shippingMethods) {
            $shippingMethods = explode(',', $shippingMethods);
        }

        if (array_key_exists("q", $params)) {
            $productCollection = $this->productFactory->create()
                ->addAttributeToSelect('*')
                ->addFieldToFilter("status",1)
                ->addFieldToFilter(
                    [
                        ['attribute' => 'name', 'like in' => $condition],
                        ['attribute' => 'sku', 'like in' => $condition]
                    ]
                );
        } else {
            $productCollection = $this->productFactory->create()
                ->addAttributeToSelect('*');
        }

        if ($shippingMethods) {
            $array = [];
            foreach ($shippingMethods as $shippingMethod) {
                $array[] = [
                    'attribute' => 'sway_allow_shipping_methods',
                    'like' => $shippingMethod
                ];
            }
            $productCollection->addAttributeToFilter($array);
        }

        if ($categoryId) {
            $productCollection->getSelect()->where(
                "(
                        e.entity_id IN(
                          (
                            SELECT
                              `cat`.`product_id`
                            FROM
                              `catalog_category_product` AS `cat`
                            WHERE
                              (
                                cat.category_id IN(" . $categoryId . ")
                              )
                          )
                        )
                      )");
        }

        if ($star) {
            $star = $star * 20;
            $productCollection->getSelect()->joinLeft(array('rova' => 'rating_option_vote_aggregated'), 'e.entity_id =rova.entity_pk_value', array("percent" => 'percent'))->group('e.entity_id');
            $productCollection->getSelect()->where("rova.percent >= $star");
        }

        if ($priceSort) {
            $productCollection->setOrder('price', $priceSort);
        }

        if ($bestSeller) {
            $productCollection->getSelect()->order('number_sell '. $bestSeller);
        }

        if ($createdAt) {
            $productCollection->getSelect()->order('created_at '. $createdAt);
        }

        if($nearYou) {
            $productCollection = $this->getProductsNearYou(1, $nearYou, $pageSize, $productCollection);
        }

        $productCollection->setPageSize($limit)->setCurPage($pageSize);
        $productCollection->load();
        return $productCollection;
    }

    private function getProductsNearYou($storeId, $ipAddress, $pageSize, $productCollection)
    {
        $resultIds = [];
        $range = $this->convertIpAddress($ipAddress);
        $ipv4 = $this->getIPV4StringWithRange($range);
        if ($ipv4) {
            $stateName = $ipv4->getData('state_name');
            if ($stateName) {
                $stateNameSlug = $this->doveExpressConfig->createSlug($stateName);
                $vietnamLocation = $this->getVietnamLocationLikeCodename($stateNameSlug);
                $vietnamLocationId = $vietnamLocation->getData('vietnamlocation_id');
                $productCollection
                    ->addFieldToFilter('sway_vietnam_location', ['like' => "%$vietnamLocationId%"]);
                if (count($productCollection->getData()) > 0) {
                    foreach ($productCollection->getData() as $product) {
                        $locationArr = explode(',', $product['sway_vietnam_location']);
                        if (in_array($vietnamLocationId, $locationArr)) {
                            array_push($resultIds, $product['entity_id']);
                        }
                    }
                }
            }
        }

        $collection = $this->productFactory->create();
        $collection->addAttributeToSelect('*');
        $productIds = (count($resultIds) > 0) ? $resultIds : $collection->getAllIds();
        shuffle($productIds);
        $randomProductIds = array_slice($productIds, 0, $pageSize);

        return $this->productFactory->create()
            ->addAttributeToSelect('*')
            ->setStoreId($storeId)
            ->addIdFilter($randomProductIds)
            ->setPageSize($pageSize);
    }

    /**
     * @param $ipAddress
     * @return int
     */
    private function convertIpAddress($ipAddress)
    {
        $ipAsNumber = ip2long($ipAddress);
        return ($ipAsNumber === false) ? null : $ipAsNumber;
    }

    /**
     * @param $range
     * @return DataObject
     */
    private function getIPV4StringWithRange($range)
    {
        return $this->iPV4CollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('start_range', ['lteq' => $range])
            ->addFieldToFilter('end_range', ['gteq' => $range])
            ->getFirstItem();
    }

    /**
     * @param $codename
     * @return DataObject
     */
    private function getVietnamLocationLikeCodename($codename)
    {
        return $this->vietnamLocationCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('codename', ['like' => "%$codename%"])
            ->addFieldToFilter('type', 'province')
            ->getFirstItem();
    }
}
