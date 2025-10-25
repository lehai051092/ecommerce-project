<?php

namespace Sway\Marketplace\Block\Product;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Block\Product\Context;
use Magento\Catalog\Helper\Category as CategoryHelper;
use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory;
use Magento\Cms\Helper\Wysiwyg\Images;
use Magento\Directory\Model\Currency;
use Magento\Framework\App\CacheInterface;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\DB\Helper as FrameworkDbHelper;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\GoogleOptimizer\Model\Code as ModelCode;
use Webkul\Marketplace\Helper\Data as HelperData;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\Collection;

class Create extends \Webkul\Marketplace\Block\Product\Create
{
    public const TREE_ROOT_ID = 0;
    /**
     * @var Collection
     */
    private $locationCollection;

    private $cacheInterface;

    public function __construct(
        \Magento\Catalog\Block\Product\Context $context,
        Product                                $product,
        Category                               $category,
        ModelCode                              $modelCode,
        HelperData                             $helperData,
        ProductRepositoryInterface             $productRepository,
        CollectionFactory                      $categoryCollectionFactory,
        FrameworkDbHelper                      $frameworkDbHelper,
        CategoryHelper                         $categoryHelper,
        DataPersistorInterface                 $dataPersistor,
        SerializerInterface                    $serializer,
        \Magento\Cms\Helper\Wysiwyg\Images     $wysiwygImages = null,
        CacheInterface                         $cacheInterface = null,
        \Magento\Directory\Model\Currency      $currency,
        Collection                             $locationCollection,
        array                                  $data = []
    ) {
        parent::__construct(
            $context,
            $product,
            $category,
            $modelCode,
            $helperData,
            $productRepository,
            $categoryCollectionFactory,
            $frameworkDbHelper,
            $categoryHelper,
            $dataPersistor,
            $serializer,
            $wysiwygImages,
            $cacheInterface,
            $currency,
            $data
        );
        $this->locationCollection = $locationCollection;
        $this->cacheInterface = $cacheInterface ?: \Magento\Framework\App\ObjectManager::getInstance()
            ->create(CacheInterface::class);
    }

    /**
     * @param $filter
     * @return bool|string
     */
    public function retrieveLocationTree($filter = null)
    {
        $storeId = $this->_helperData->getCurrentStoreId();
        $cachedSwayLocationTree = $this->getCacheModel()->load('seller_location_tree_sway_' . (string)$storeId . '_' . $filter);
        if ($cachedSwayLocationTree) {
            return json_encode($this->serializer->unserialize($cachedSwayLocationTree));
        }

        $collection = $this->locationCollection
            ->addFieldToSelect(['name', 'parent_id']);

        $locationById = [
            self::TREE_ROOT_ID => [
                'value' => self::TREE_ROOT_ID,
                'optgroup' => null,
            ],
        ];
        foreach ($collection as $location) {
            foreach ([$location->getData('vietnamlocation_id'), $location->getData('parent_id')] as $locationId) {
                if (!isset($locationById[$locationId])) {
                    $locationById[$locationId] = ['value' => $locationId];
                }
            }
            $locationById[$location->getData('vietnamlocation_id')]['is_active'] = 1;
            $locationById[$location->getData('vietnamlocation_id')]['label'] = $location->getData('name');
            $locationById[$location->getData('parent_id')]['optgroup'][] = &$locationById[$location->getData('vietnamlocation_id')];
        }

        $this->getCacheModel()->save(
            $this->serializer->serialize($locationById[0]['optgroup']),
            'seller_location_tree_sway_' . (string)$storeId . '_' . $filter,
            [
                Category::CACHE_TAG,
                \Magento\Framework\App\Cache\Type\Block::CACHE_TAG
            ]
        );

        return $this->serializer->serialize($locationById[0]['optgroup']);
    }
    private function getCacheModel()
    {
        return $this->cacheInterface;
    }

    public function getPersistentData()
    {
        $persistentData = (array)$this->dataPersistor->get('seller_catalog_product');
        $fields = [
            "set" => "",
            "type" => "",
            "product" => [
                "name" => "",
                "category_ids" => [],
                "sway_vietnam_location" => [],
                "description" => "",
                "short_description" => "",
                "sku" => "",
                "price" => "",
                "special_price" => "",
                "special_from_date" => "",
                "special_to_date" => "",
                "product_has_weight" => 1,
                "weight" => "",
                "mp_product_cart_limit" => "",
                "visibility" => "",
                "tax_class_id" => "",
                "url_key" => "",
                "meta_title" => "",
                "meta_keyword" => "",
                "meta_description" => "",
                "quantity_and_stock_status" => [
                    "is_in_stock" => 1,
                    "qty" => ""
                ],
                "image" => "",
                "small_image" => "",
                "thumbnail" => ""
            ],
        ];

        $persistentData = $this->setFieldsValue($persistentData, $fields);
        $this->dataPersistor->clear('seller_catalog_product');
        return $persistentData;
    }

}
