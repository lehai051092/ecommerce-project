<?php
declare(strict_types=1);

namespace Sway\Catalog\Model\Product;

use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Sales\Model\ResourceModel\Report\Bestsellers\CollectionFactory as BestSellersCollectionFactory;

class ProductBestSellers
{
    /**
     * @var BestSellersCollectionFactory
     */
    protected $bestSellersCollectionFactory;

    /**
     * @var ProductCollectionFactory
     */
    protected $productCollectionFactory;

    /**
     * ProductBestSellers constructor.
     * @param BestSellersCollectionFactory $bestSellersCollectionFactory
     * @param ProductCollectionFactory $productCollectionFactory
     */
    public function __construct(
        BestSellersCollectionFactory $bestSellersCollectionFactory,
        ProductCollectionFactory $productCollectionFactory
    ) {
        $this->bestSellersCollectionFactory = $bestSellersCollectionFactory;
        $this->productCollectionFactory = $productCollectionFactory;
    }

    /**
     * Get collection of best-seller products
     * @param $storeId
     * @param int $productCount
     * @param string $period
     * @return Collection
     */
    public function getProductBestSellersCollection($storeId, string $period = 'month', int $productCount = 5)
    {
        $productIds = [];
        $bestSellers = $this->bestSellersCollectionFactory->create()->setPeriod($period);
        foreach ($bestSellers as $product) {
            $productIds[] = $product->getProductId();
        }

        $collection = $this->productCollectionFactory->create()->addIdFilter($productIds);
        $collection->addAttributeToSelect('*')
            ->addMinimalPrice()
            ->addFinalPrice()
            ->addTaxPercents()
            ->addStoreFilter($storeId)
            ->setPageSize($productCount);
        return $collection;
    }
}
