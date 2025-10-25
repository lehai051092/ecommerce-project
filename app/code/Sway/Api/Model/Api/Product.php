<?php


namespace Sway\Api\Model\Api;


use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryFactory;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductFactory;
use Magento\Catalog\Model\Product as ProductCollection;
use Magento\Sales\Model\ResourceModel\Report\Bestsellers\CollectionFactory as BestSellersCollectionFactory;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Framework\Webapi\Response as ResponseConstraint;
use Magento\Framework\Webapi\Exception;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Catalog\Model\Product\Option;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\CatalogInventory\Api\StockStateInterface;
use Sway\DoveExpressShipping\Helper\DoveExpressConfig;
use Sway\PageBuilder\Model\ResourceModel\IPV4\CollectionFactory as IPV4CollectionFactory;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory as VietnamLocationCollectionFactory;
use Magento\Framework\Stdlib\DateTime\DateTime;

class Product
{
    protected $resourceConnection;

    protected $response;

    protected $categoryFactory;

    protected $productFactory;

    protected $productCollection;

    protected $option;

    protected $stockState;

    protected $request;

    protected $bestSellersCollectionFactory;

    protected $customerSession;

    protected $iPV4CollectionFactory;

    protected $vietnamLocationCollectionFactory;

    protected $doveExpressConfig;

    protected $date;

    public function __construct(
        ResourceConnection $resourceConnection,
        Response $response,
        CategoryFactory $categoryFactory,
        ProductFactory $productFactory,
        Option $option,
        StockStateInterface $stockState,
        ProductCollection $productCollection,
        Request $request,
        BestSellersCollectionFactory $bestSellersCollectionFactory,
        CustomerSession $customerSession,
        IPV4CollectionFactory $iPV4CollectionFactory,
        VietnamLocationCollectionFactory $vietnamLocationCollectionFactory,
        DoveExpressConfig $doveExpressConfig,
        DateTime $date
    ) {
        $this->resourceConnection = $resourceConnection;
        $this->response = $response;
        $this->categoryFactory = $categoryFactory;
        $this->productFactory = $productFactory;
        $this->productCollection = $productCollection;
        $this->option = $option;
        $this->stockState = $stockState;
        $this->request = $request;
        $this->bestSellersCollectionFactory = $bestSellersCollectionFactory;
        $this->customerSession = $customerSession;
        $this->iPV4CollectionFactory = $iPV4CollectionFactory;
        $this->vietnamLocationCollectionFactory = $vietnamLocationCollectionFactory;
        $this->doveExpressConfig = $doveExpressConfig;
        $this->date = $date;
    }

    /**
     * @inheritdoc
     */
    public function getCategoriesByProductId($product_id)
    {
        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'message' => 'No data invalid',
        ];

        $results = [];

        $product = $this->productFactory->create()
            ->addAttributeToSelect('*')
            ->addStoreFilter()
            ->addFieldToFilter('entity_id', $product_id)
            ->addCategoryIds()
            ->getFirstItem();
        $categoryIds = $product->getCategoryIds();

        $categories = $this->categoryFactory->create()
            ->addAttributeToSelect('*')
            ->addFieldToFilter('entity_id', ['in' => $categoryIds]);

        if ($categories) {
            $results['items'] = $categories->toArray();

            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $results
            ];
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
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

        $page = ($this->request->getParam('page')) ? $this->request->getParam('page') : 1;
        $pageSize = ($this->request->getParam('limit')) ? $this->request->getParam('limit') : 10;
        $categoryId = ($this->request->getParam('categoryId')) ? $this->request->getParam('categoryId') : null;
        $shippingMethods = ($this->request->getParam('shippingMethod')) ? $this->request->getParam('shippingMethod') : null;
        $priceSort = ($this->request->getParam('priceSort')) ? $this->request->getParam('priceSort') : null;
        $star = ($this->request->getParam('ratingStar')) ? $this->request->getParam('ratingStar') : null;

        if ($shippingMethods) {
            $shippingMethods = explode(',', $shippingMethods);
        }

        $listParam = $this->request->getParam('list');
        if ($listParam) {
            if ($listParam == 'best_seller') {
                $productIds = [];
                $bestSellers = $this->bestSellersCollectionFactory->create()->setPeriod('month');
                foreach ($bestSellers as $product) {
                    $productIds[] = $product->getProductId();
                }

                $collection = $this->productFactory->create()->addIdFilter($productIds);
                $collection->addAttributeToSelect('*')
                    ->addFieldToFilter("status",1)
                    ->addMinimalPrice()
                    ->addFinalPrice()
                    ->addTaxPercents()
                    ->addStoreFilter(1)
                    ->setPageSize($pageSize)
                    ->setCurPage($page);

                $products = $collection->toArray();
                $products = $this->getCustomOptions($products);

                $data = [
                    'status' => ResponseConstraint::HTTP_OK,
                    'data' => $products
                ];
            } elseif ($listParam == 'promotion') {
                $customerGroupId = $this->customerSession->getCustomerGroupId();

                $collection = $this->productFactory->create();
                $collection->addAttributeToSelect('*')
                    ->addFieldToFilter("status",1)
                    ->addStoreFilter(1)
                    ->getSelect()->join('catalog_product_index_price as price_index', 'e.entity_id = price_index.entity_id');
                $collection->addPriceData($customerGroupId, 1)
                    ->getSelect()
                    ->where('price_index.final_price < price_index.price');

                $productIds = $collection->getAllIds();
                shuffle($productIds);
                $randomProductIds = array_slice($productIds, 0, $pageSize);
                $randomProductCollection = $this->productFactory->create();
                $randomProductCollection
                    ->addAttributeToSelect('*')
                    ->addFieldToFilter("status",1)
                    ->addIdFilter($randomProductIds)
                    ->setPageSize($pageSize)
                    ->setCurPage($page);

                $products = $randomProductCollection->toArray();
                $products = $this->getCustomOptions($products);

                $data = [
                    'status' => ResponseConstraint::HTTP_OK,
                    'data' => $products,
                ];
            } elseif ($listParam == 'recommended') {
                $collection = $this->productFactory->create();
                $collection->addAttributeToSelect('*')->addFieldToFilter("status",1)->addStoreFilter(1);
                $productIds = $collection->getAllIds();

                shuffle($productIds);
                $randomProductIds = array_slice($productIds, 0, $pageSize);
                $randomProductCollection = $this->productFactory->create();
                $randomProductCollection
                    ->addAttributeToSelect('*')
                    ->addFieldToFilter("status",1)
                    ->addIdFilter($randomProductIds)
                    ->setPageSize($pageSize)
                    ->setCurPage($page);

                $products = $randomProductCollection->toArray();
                $products = $this->getCustomOptions($products);

                $data = [
                    'status' => ResponseConstraint::HTTP_OK,
                    'data' => $products,
                ];
            } elseif ($listParam == 'near_you') {
                $ipAddress = $this->request->getParam('ip');
                $productsCollection = $this->getProductsNearYou(1, $ipAddress, $pageSize, $page);
                $products = $productsCollection->toArray();
                $products = $this->getCustomOptions($products);

                $data = [
                    'status' => ResponseConstraint::HTTP_OK,
                    'data' => $products,
                ];
            } elseif ($listParam == 'flashSale' || $listParam = 'flashSaleUp25') {
                $whereCondition = $listParam == 'flashSale' ? '<' : '>=';
                $today = $this->date->date('Y-m-d 00:00:00');
                $tomorrow = $this->date->date('Y-m-d 00:00:00', strtotime($today. "+1 days"));
                $connection = $this->resourceConnection->getConnection();
                $sql = "SELECT `e`.*,
                       `price_index`.`price`,
                       `price_index`.`tax_class_id`,
                       `price_index`.`final_price`,
                       IF(price_index.tier_price IS NOT NULL, LEAST(price_index.min_price, price_index.tier_price), price_index.min_price) AS `minimal_price`,
                       `price_index`.`min_price`,
                       `price_index`.`max_price`,
                       `price_index`.`tier_price`,
                       ((`price_index`.`price` - `special_price`.`value`) / `price_index`.`price`) * 100 as `flashSale`,
                       IF(at_special_from_date.value_id > 0, at_special_from_date.value, at_special_from_date_default.value) AS `special_from_date`,
                       IF(at_special_to_date.value_id > 0, at_special_to_date.value, at_special_to_date_default.value) AS `special_to_date`
                FROM `catalog_product_entity` AS `e`
                INNER JOIN `catalog_product_index_price` AS `price_index` ON price_index.entity_id = e.entity_id
                AND price_index.customer_group_id = 0
                AND price_index.website_id = '1'
                LEFT JOIN `catalog_product_entity_decimal` AS `special_price` ON (`special_price`.`entity_id` = `e`.`entity_id`)
                AND (`special_price`.`attribute_id` = '78')
                AND `special_price`.`store_id` = 0
                LEFT JOIN `catalog_product_entity_datetime` AS `at_special_from_date_default` ON (`at_special_from_date_default`.`entity_id` = `e`.`entity_id`)
                AND (`at_special_from_date_default`.`attribute_id` = '79')
                AND `at_special_from_date_default`.`store_id` = 0
                LEFT JOIN `catalog_product_entity_datetime` AS `at_special_from_date` ON (`at_special_from_date`.`entity_id` = `e`.`entity_id`)
                AND (`at_special_from_date`.`attribute_id` = '79')
                AND (`at_special_from_date`.`store_id` = 1)
                LEFT JOIN `catalog_product_entity_datetime` AS `at_special_to_date_default` ON (`at_special_to_date_default`.`entity_id` = `e`.`entity_id`)
                AND (`at_special_to_date_default`.`attribute_id` = '80')
                AND `at_special_to_date_default`.`store_id` = 0
                LEFT JOIN `catalog_product_entity_datetime` AS `at_special_to_date` ON (`at_special_to_date`.`entity_id` = `e`.`entity_id`)
                AND (`at_special_to_date`.`attribute_id` = '80')
                AND (`at_special_to_date`.`store_id` = 1)
                WHERE (IF(at_special_from_date.value_id > 0, at_special_from_date.value, at_special_from_date_default.value) <= '".$today."')
                  AND (IF(at_special_to_date.value_id > 0, at_special_to_date.value, at_special_to_date_default.value) <= '".$tomorrow."')
                AND ((`price_index`.`price` - `special_price`.`value`) / `price_index`.`price`) * 100 ". $whereCondition." 25
                ";
                $collection = $connection->fetchAll($sql);

                $productIds = [];
                $products = [];

                foreach ($collection as $p) {
                    $productIds[] = $p['entity_id'];
                }

                if(count($productIds)) {
                    $productsCollection = $this->productFactory->create()
                        ->addAttributeToSelect('*')
                        ->addFieldToFilter("status",1)
                        ->setStoreId(0)
                        ->addIdFilter($productIds)
                        ->setPageSize($pageSize)
                        ->setCurPage($page);

                    $products = $productsCollection->toArray();
                    $products = $this->getCustomOptions($products);
                }

                $data = [
                    'status' => ResponseConstraint::HTTP_OK,
                    'data' => $products,
                ];
            }
        } else {
            $results = [];

            $collection = $this->productFactory->create();
            $collection->addAttributeToSelect('*')->addFieldToFilter("status",1);
            if ($categoryId && !$shippingMethods) {
                $categoryIds = explode(',', $categoryId);
                $collection->addCategoriesFilter(['in' => $categoryIds]);
            }

            if ($shippingMethods) {
                $array = [];
                foreach ($shippingMethods as $shippingMethod) {
                    $array[] = [
                        'attribute' => 'sway_allow_shipping_methods',
                        'like' => $shippingMethod
                    ];
                }
                $collection->addFieldToFilter("status",1)->addAttributeToFilter($array);

                if ($categoryId) {
                    $collection->getSelect()->orWhere("(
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
            }

            if($star) {
                $star = $star * 20;
                $collection->getSelect()->joinLeft(array('rova'=> 'rating_option_vote_aggregated'),'e.entity_id =rova.entity_pk_value', array("percent" => 'percent'))->group('e.entity_id');
                $collection->getSelect()->where("rova.percent >= $star");
            }

            if ($priceSort) {
                $collection->addAttributeToSort('price', $priceSort);
            }
            $collection->setPageSize($pageSize)
                ->setCurPage($page);

            if ($collection) {
                $products = $collection->toArray();
                $products = $this->getCustomOptions($products);
                $results['items'] = $products;

                $data = [
                    'status' => ResponseConstraint::HTTP_OK,
                    'data' => $results
                ];
            }
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    private function getCustomOptions($products)
    {
        foreach ($products as $key => $product) {
            $valueData = [];
            $productCollection = $this->productCollection->load($product['entity_id']);
            $price = $productCollection->getSpecialPrice() ?: $productCollection->getPrice();
            $product['product_sell'] = ($productCollection->getNumberSell() > 100) ? $productCollection->getNumberSell(): 100;
            $product['quantity'] = $this->stockState->getStockQty($product['entity_id']);
            $product['sale_off'] = 0;
            $product['price'] = (float)$product['price'];
            $product['special_price'] = isset($product['special_price']) && $product['special_price'] ? (float)$product['special_price'] : 0;
            if ($product['special_price']) {
                $product['flash_sale'] = (($product['price'] - $product['special_price']) / $product['price']) * 100;
            }
            if($productCollection->getSpecialPrice()){
                $product['sale_off'] = 100 - ($productCollection->getSpecialPrice() / $productCollection->getPrice() * 100);
            }
            $customOptions = $this->option->getProductOptionCollection($productCollection);
            foreach ($customOptions as $option) {
                $values = $option->getValues();
                if (empty($values)) { //check if option has values (Option can have values only if option type is checkbox, radio, multiselect or drop-down)
                    continue;
                }

                if (isset($values) && count($values)) {
                    foreach ($values as $value) {
                        $data = $value->getData();
                        if ($data['price_type'] == 'fixed') {
                            $data['total_price'] = $price + $data['price'];
                        } elseif ($data['price_type'] == 'percent') {
                            $data['total_price'] = $price + ($price * $data['price'] / 100);
                        }

                        $valueData[$option['default_title']][] = $data; //do whatever you want will value data
                    }
                }
            }
            if (isset($valueData) && count($valueData)) {
                $product['custom_options'] = $valueData;
            }

            $products[$key] = $product;
        }

        return $products;
    }

    private function getProductsNearYou($storeId, $ipAddress, $pageSize, $currentPage)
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
                $productCollection = $this->productFactory->create()
                    ->addFieldToSelect('*')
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
        $collection->addAttributeToSelect('*') ->addFieldToFilter("status",1);
        $productIds = (count($resultIds) > 0) ? $resultIds : $collection->getAllIds();
        shuffle($productIds);
        $randomProductIds = array_slice($productIds, 0, $pageSize);

        return $this->productFactory->create()
            ->addAttributeToSelect('*')
            ->addFieldToFilter("status",1)
            ->setStoreId($storeId)
            ->addIdFilter($randomProductIds)
            ->setPageSize($pageSize)
            ->setCurPage($currentPage);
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
