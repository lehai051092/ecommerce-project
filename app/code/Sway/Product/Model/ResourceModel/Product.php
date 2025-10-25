<?php

namespace Sway\Product\Model\ResourceModel;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Customer\Model\CustomerFactory;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Review\Model\ResourceModel\Review\CollectionFactory as ReviewCollectionFactory;
use Magento\Review\Model\ReviewFactory;
use Magento\Store\Model\StoreManagerInterface;
use Sway\AdvancedReview\Helper\ImageHelper;
use Sway\Api\Helper\Data as ApiHelper;
use Sway\Marketplace\Helper\Data as MarketplaceHelper;
use Sway\Product\Api\ProductInterface;
use Magento\Catalog\Model\Product as ProductCollection;
use Magento\CatalogInventory\Api\StockStateInterface;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory as LocationCollectionFactory;
use function GuzzleHttp\json_encode;
use Magento\Catalog\Model\Product\Option;

class Product implements ProductInterface
{
    protected $productRepository;

    protected $reviewCollectionFactory;

    protected $imageHelper;

    protected $response;

    protected $reviewFactory;

    protected $storeManager;

    protected $productCollection;

    protected $stockState;

    protected $option;

    protected $resourceConnection;

    protected $customerFactory;

    protected $apiHelper;

    protected $marketplaceHelper;

    protected $locationCollectionFactory;

    public function __construct(
        ProductRepositoryInterface $productRepository,
        ReviewCollectionFactory    $reviewCollectionFactory,
        ImageHelper                $imageHelper,
        Response                   $response,
        ReviewFactory              $reviewFactory,
        ProductCollection          $productCollection,
        Option                     $option,
        StockStateInterface        $stockState,
        StoreManagerInterface      $storeManagerInterface,
        ResourceConnection         $resourceConnection,
        CustomerFactory            $customerFactory,
        ApiHelper                  $apiHelper,
        MarketplaceHelper          $marketplaceHelper,
        LocationCollectionFactory  $locationCollectionFactory
    )
    {
        $this->productRepository = $productRepository;
        $this->reviewCollectionFactory = $reviewCollectionFactory;
        $this->imageHelper = $imageHelper;
        $this->response = $response;
        $this->reviewFactory = $reviewFactory;
        $this->productCollection = $productCollection;
        $this->option = $option;
        $this->stockState = $stockState;
        $this->storeManager = $storeManagerInterface;
        $this->resourceConnection = $resourceConnection;
        $this->customerFactory = $customerFactory;
        $this->apiHelper = $apiHelper;
        $this->marketplaceHelper = $marketplaceHelper;
        $this->locationCollectionFactory = $locationCollectionFactory;
    }

    /**
     * {@inheritdoc}
     */
    public function get($sku)
    {
        try {
            $product = $this->productRepository->get($sku);
            $productId = $product->getId();
            $productArr[] = $product->getData();

            // add seller
            $sellerId = $this->marketplaceHelper->getSellerIdByProductId($productId);
            $seller = $this->marketplaceHelper->getSellerInfo($sellerId);
            $productArr['seller'] = $seller;
            $productArr['seller']['seller_id'] = $sellerId;

            // add product sell
            $productModel = $this->productCollection->load($productId);
            $productArr['product_sell'] = ($productModel->getNumberSell() > 100) ? $productModel->getNumberSell() : 100;

            // add stock
            $productArr['quantity'] = $this->stockState->getStockQty($productId);

            // add sale off
            $productArr['sale_off'] = 0;
            if ($productModel->getSpecialPrice()) {
                $productArr['sale_off'] = 100 - ($productModel->getSpecialPrice() / $productModel->getPrice() * 100);
            }

            // add custom options
            if ($product->getData('has_options') && $product->getData('required_options')) {
                foreach ($product->getOptions() as $option) {
                    foreach ($option->getValues() as $index => $value) {
                        $productArr['custom_options'][$index] = $value->getData();
                    }
                }
            }

            // add data transportable area
            if ($product->getData('sway_vietnam_location')) {
                $swayVietNamLocation = $product->getData('sway_vietnam_location');
                $collectionFilterByLocationAssign = $this->locationCollectionFactory->create();
                $collectionFilterByLocationAssign->addFieldToFilter('vietnamlocation_id', ['in' => $swayVietNamLocation]);

                foreach ($collectionFilterByLocationAssign->getData() as $data) {
                    $productArr['transportable_area'][] = $data['name'];
                }
            }

            return $this->apiHelper->responseSuccess(
                [
                    'product' => $productArr,
                ],
                __('Lấy thông tin sản phẩm thành công')
            );
        } catch (NoSuchEntityException $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    /**
     * {@inheritdoc}
     */
    public function getReviews($sku)
    {
        $product = $this->productRepository->get($sku);

        $reviewCollection = $this->reviewCollectionFactory->create();
        $reviewCollection->addStatusFilter(
            \Magento\Review\Model\Review::STATUS_APPROVED
        )->addEntityFilter(
            'product',
            $product->getId()
        )->setDateOrder()->getSelect()->joinLeft(
            ['image' => 'Sway_advanced_review_images'],
            'image.review_id = main_table.review_id',
            ['image' => 'image.path']
        )->joinLeft(
            ['votes' => 'rating_option_vote'],
            'main_table.review_id = votes.review_id AND votes.rating_id = 1', //only get quanlity vote
            [
                'value' => 'votes.value',
                'percent' => 'votes.percent',
            ]
        )->group('main_table.review_id');

        $result = [];

        foreach ($reviewCollection->getItems() as $review) {
            $item = $review->getData();
            if (isset($item['image'])) {
                $item['image'] = $this->imageHelper->getFullPath($item['image']);
            }

            $result[] = $item;
        }

        return $result;
    }

    /**
     * {@inheritdoc}
     */
    public function getStatistic($sku)
    {
        $product = $this->productRepository->get($sku);

        $reviewCollection = $this->reviewCollectionFactory->create();
        $reviewsCount = $reviewCollection->addStatusFilter(
            \Magento\Review\Model\Review::STATUS_APPROVED
        )->addEntityFilter(
            'product',
            $product->getId()
        )->count();

        $this->reviewFactory->create()->getEntitySummary($product, $this->storeManager->getStore()->getId());
        $ratingSummary = $product->getRatingSummary()->getRatingSummary();

        $response = [
            'reviews_count' => $reviewsCount,
            'sell_number' => (int)$product->getNumberSell(),
            'rate_summary' => $ratingSummary,
        ];

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($response))
            ->sendResponse();
    }

    /**
     * {@inheritdoc}
     */
    public function getLocation($sku)
    {
        $province = $district = $ward = $productLocationName = [];
        $product = $this->productRepository->get($sku);
        $collectionFilterByLocationAssign = $this->locationCollectionFactory->create();
        $swayVietNamLocation = $product->getData('sway_vietnam_location');
        if ($swayVietNamLocation) {
            $collectionFilterByLocationAssign->addFieldToFilter('vietnamlocation_id', ['in' => $swayVietNamLocation]);
        }

        $allData = $this->locationCollectionFactory->create();
        $regionAssign = $provinceAssign = $districtAssign = [];
        foreach ($collectionFilterByLocationAssign as $locationDetail) {
            if ($swayVietNamLocation) {
                $productLocationName[$locationDetail->getVietnamLocationId()] = $locationDetail->getName();
            } else {
                $productLocationName = "Giao toàn quôc";
            }
            switch ($locationDetail->getType()) {
                case "regions" :
                    $regionAssign['entity_id'][$locationDetail->getVietnamlocationId()] = $locationDetail->getVietnamlocationId();
                    break;
                case "province" :
                    $provinceAssign['entity_id'][] = $locationDetail->getCode();
                    $provinceAssign['parent'][$locationDetail->getVietnamlocationId()] = $locationDetail->getParentId();
                    break;
                case "district" :
                    $districtAssign['entity_id'][$locationDetail->getVietnamlocationId()] = $locationDetail->getCode();
                    $districtAssign['parent'][$locationDetail->getVietnamlocationId()] = $locationDetail->getProvinceCode();
                    break;
                default:
                    break;
            }
        }
        if ($regionAssign) {
            $allData->getSelect()->orWhere("region_code IN(" . implode(',', $regionAssign['entity_id']) . ")");
        }
        if ($provinceAssign) {
            $allData->getSelect()->orWhere("province_code IN(" . implode(',', $provinceAssign['entity_id']) . ")");
            $allData->getSelect()->orWhere("code IN(" . implode(',', $provinceAssign['entity_id']) . ") and type = 'province'");
        }
        if (!empty($districtAssign)) {
            $allData->getSelect()->orWhere("district_code IN(" . implode(',', $districtAssign['entity_id']) . ")");
            $allData->getSelect()->orWhere("code IN(" . implode(',', $districtAssign['entity_id']) . ") and type IN('district','province')");
            $allData->getSelect()->orWhere("code IN(" . implode(',', $districtAssign['parent']) . ") and type = 'province'");
        }
        foreach ($allData as $location) {
            switch ($location->getType()) {
                case "province" :
                    $this->formatLocation($location, $province, $location->getType());
                    break;
                case "district" :
                    $this->formatLocation($location, $district, $location->getType());
                    break;
                case "ward" :
                    $this->formatLocation($location, $ward, $location->getType());
                    break;
            }
        }
        return $this->apiHelper->responseSuccess(
            [
                'allow_location' => [
                    'province' => $province,
                    'district' => $district,
                    'ward' => $ward
                ],
                'location_config' => $productLocationName
            ],
            __('Lấy thông tin khu vực bán hàng thành công')
        );
    }

    /**
     * @param $location
     * @param $dataUpdate
     * @param $type
     * @return array
     */
    public function formatLocation($location, &$dataUpdate, $type)
    {
        $dataUpdate[$location->getId()] = [
            'id' => $location->getId(),
            'parent_id' => $location->getParentId(),
            'name' => $location->getName(),
            'type' => $location->getType(),
            'codename' => $location->getCodename(),
            'code' => $location->getCode()
        ];
        if ($type == "province") {
            $dataUpdate[$location->getId()]['region_code'] = $location->getRegionCode();
        } else if ($type == "district") {
            $dataUpdate[$location->getId()]['province_code'] = $location->getProvinceCode();
        } else if( $type == "ward") {
            $dataUpdate[$location->getId()]['district_code'] = $location->getDistrictCode();
        }
        return $dataUpdate;
    }
}
