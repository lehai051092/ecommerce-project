<?php
declare(strict_types=1);

namespace Sway\PageBuilder\Plugin\Catalog\Block\Product;

use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\CatalogWidget\Block\Product\ProductsList;
use Magento\Framework\Exception\LocalizedException;
use Magento\PageBuilder\Model\Catalog\Sorting;
use Magento\Catalog\Model\Category;
use Magento\CatalogInventory\Helper\Stock;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Sway\Catalog\Helper\Catalog;
use Sway\Catalog\Model\Product\ProductBestSellers;
use Sway\PageBuilder\Model\ListRecommendedProducts;
use Sway\PageBuilder\Model\ProductsNearYou;
use Sway\PageBuilder\Model\PromotionProducts;

/**
 * Catalog Products List widget block plugin
 */
class ProductsListPlugin
{
    private array $listProducts = [
        'sway_best_selling',
        'sway_promotion_products',
        'sway_recommended_products',
        'sway_products_near_you',
    ];

    /**
     * @var Sorting
     */
    private $sorting;

    /**
     * @var Stock
     */
    private $stock;

    /**
     * @var CategoryRepositoryInterface
     */
    private $categoryRepository;

    /**
     * @var ProductBestSellers
     */
    private $productBestSellers;

    /**
     * @var PromotionProducts
     */
    private $promotionProducts;

    /**
     * @var ListRecommendedProducts
     */
    private $recommendedProducts;

    /**
     * @var ProductsNearYou
     */
    private $productsNearYou;

    /**
     * @var Catalog
     */
    private $catalogHelper;

    /**
     * @param Sorting $sorting
     * @param Stock $stock
     * @param CategoryRepositoryInterface $categoryRepository
     * @param ProductBestSellers $productBestSellers
     * @param PromotionProducts $promotionProducts
     * @param ListRecommendedProducts $recommendedProducts
     * @param ProductsNearYou $productsNearYou
     * @param Catalog $catalogHelper
     */
    public function __construct(
        Sorting $sorting,
        Stock $stock,
        CategoryRepositoryInterface $categoryRepository,
        ProductBestSellers $productBestSellers,
        PromotionProducts $promotionProducts,
        ListRecommendedProducts $recommendedProducts,
        ProductsNearYou $productsNearYou,
        Catalog $catalogHelper
    ) {
        $this->sorting = $sorting;
        $this->stock = $stock;
        $this->categoryRepository = $categoryRepository;
        $this->productBestSellers = $productBestSellers;
        $this->promotionProducts = $promotionProducts;
        $this->recommendedProducts = $recommendedProducts;
        $this->productsNearYou = $productsNearYou;
        $this->catalogHelper = $catalogHelper;
    }

    /**
     * Allow to sort product collection
     *
     * @param ProductsList $subject
     * @param Collection $result
     * @return Collection
     * @throws NoSuchEntityException
     */
    public function afterCreateCollection(
        ProductsList $subject,
        Collection $result
    ) {
        $conditionOption = $subject->getData('condition_option');
        $categoryId = $conditionOption === 'category_ids' ? $subject->getData('condition_option_value') : null;
        $sortOption = $subject->getData('sort_order');

        $this->stock->addIsInStockFilterToCollection($result);

        $storeId = $subject->getData('store_id');
        $productCount = (int)$subject->getData('products_count');

        if (array_contains($this->listProducts, $conditionOption)) {
            try {
                $result = $this->handlerListProducts($conditionOption, $storeId, $productCount);
            } catch (NoSuchEntityException | LocalizedException) {
                throw new NoSuchEntityException();
            }
        }

        if (!empty($categoryId)) {
            try {
                $category = $this->categoryRepository->get($categoryId);
            } catch (NoSuchEntityException $noEntityException) {
                $category = null;
            }
            if ($category) {
                $result->addCategoryFilter($category);
            }
        }

        if (!empty($sortOption)) {
            return $this->sorting->applySorting($sortOption, $result);
        }

        return $result;
    }

    /**
     * Include sort order in cache key
     *
     * @param ProductsList $subject
     * @param array $cacheKeys
     * @return array
     */
    public function afterGetCacheKeyInfo(ProductsList $subject, array $cacheKeys)
    {
        $cacheKeys[] = $subject->getData('sort_order');
        $cacheKeys[] = $subject->getData('condition_option');
        return $cacheKeys;
    }

    /**
     * Add category cache identifier
     *
     * @param ProductsList $subject
     * @param array $result
     * @return array
     */
    public function afterGetIdentities(ProductsList $subject, array $result)
    {
        $conditionOption = $subject->getData('condition_option');
        $categoryId = $conditionOption === 'category_ids' ? $subject->getData('condition_option_value') : null;
        $sortOption = $subject->getData('sort_order');

        if (!empty($categoryId) && $sortOption === 'position') {
            $result[] = Category::CACHE_TAG . '_' . $categoryId;
        }
        return $result;
    }

    /**
     * @param $conditionOption
     * @param $storeId
     * @param $productCount
     * @return Collection|CollectionFactory|\Sway\PageBuilder\Model\CollectionFactory
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    private function handlerListProducts($conditionOption, $storeId, $productCount)
    {
        switch ($conditionOption) {
            case 'sway_best_selling':
                $period = $this->catalogHelper->getPeriodProductListBestSellers();
                return $this->productBestSellers->getProductBestSellersCollection($storeId, $period, $productCount);
            case 'sway_promotion_products':
                return $this->promotionProducts->getPromotionProductsCollection($storeId, $productCount);
            case 'sway_recommended_products':
                return $this->recommendedProducts->getRecommendedProductsCollection($storeId, $productCount);
            case 'sway_products_near_you':
                return $this->productsNearYou->getProductsNearYou($storeId, $productCount);
            default:
                break;
        }
    }
}
