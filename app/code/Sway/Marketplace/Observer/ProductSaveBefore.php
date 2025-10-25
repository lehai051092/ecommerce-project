<?php
declare(strict_types=1);

namespace Sway\Marketplace\Observer;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Sway\Marketplace\Model\Attribute\CompareProductAttribute;
use Webkul\Marketplace\Model\ProductFactory;
use Webkul\Marketplace\Model\ResourceModel\Product\CollectionFactory as MarketplaceProductCollectionFactory;

/**
 * Class Sway\Marketplace\Observer\ProductSaveBefore
 */
class ProductSaveBefore implements ObserverInterface
{
    /**
     * @var ProductRepositoryInterface
     */
    private $productRepository;

    /**
     * @var CompareProductAttribute
     */
    private $compareProductAttribute;
    private $marketplaceProductCollectionFactory;

    /**
     * @param ProductRepositoryInterface $productRepository
     * @param CompareProductAttribute $compareProductAttribute
     * @param ProductFactory $productModel
     */
    public function __construct(
        ProductRepositoryInterface $productRepository,
        CompareProductAttribute    $compareProductAttribute,
        MarketplaceProductCollectionFactory          $marketplaceProductCollectionFactory,
    ) {
        $this->productRepository = $productRepository;
        $this->compareProductAttribute = $compareProductAttribute;
        $this->marketplaceProductCollectionFactory = $marketplaceProductCollectionFactory;
    }

    /**
     * @param  Observer $observer
     * @return void
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function execute(Observer $observer)
    {
        /** @var \Magento\Catalog\Model\Product $product */
        $product = $observer->getEvent()->getProduct();
        if (is_object($product) && $product->getId()) {
            /** @var \Magento\Catalog\Model\Product $oldProduct */
            $oldProduct = $this->productRepository->getById($product->getId());
            $sellerProduct = $this->marketplaceProductCollectionFactory->create();
            $needApprove = $this->compareProductAttribute->compare($oldProduct, $product);
            $product->setFlagIsApproveRequired($needApprove);
            if ($needApprove) {
                $product->setStatus(2);
                $conditionData = "`mageproduct_id`=".$product->getId();
                $sellerProduct->setProductData(
                    $conditionData,
                    [
                        'agency_approved' => 0
                    ]
                );
            }
        } else {
            $product->setStatus(2);
        }

    }
}
