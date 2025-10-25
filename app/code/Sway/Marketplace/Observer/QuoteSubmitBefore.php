<?php
declare(strict_types=1);

namespace Sway\Marketplace\Observer;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Webkul\Marketplace\Helper\Data;

/**
 * Class Sway\Marketplace\Observer\QuoteSubmitBefore
 */
class QuoteSubmitBefore implements ObserverInterface
{
    /**
     * @var \Magento\Catalog\Api\ProductRepositoryInterface
     */
    private $productRepository;

    /**
     * @var \Webkul\Marketplace\Helper\Data
     */
    private $wkHelper;

    /**
     * @param ProductRepositoryInterface $productRepository
     * @param Data $wkHelper
     */
    public function __construct(
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Webkul\Marketplace\Helper\Data $wkHelper
    ) {
        $this->productRepository = $productRepository;
        $this->wkHelper = $wkHelper;
    }

    /**
     * @param Observer $observer
     * @return void
     * @throws NoSuchEntityException
     */
    public function execute(Observer $observer)
    {
        /** @var \Magento\Quote\Model\Quote $quote */
        $quote = $observer->getEvent()->getQuote();
        $agencyId = null;
        $sellerId = 0;
        foreach ($quote->getAllVisibleItems() as $item) {
            $product = $this->productRepository->getById($item->getProduct()->getId());
            $attr = $product->getCustomAttribute('agency_id');
            $shopId = $this->wkHelper->getSellerIdByProductId($item->getProductId());
            if ($shopId && !$sellerId) {
                $sellerId = $shopId;
            }

            $agencyId = $attr ? $attr->getValue() : null;
            if ($agencyId) {
                break;
            }
        }

        /** @var \Magento\Sales\Model\Order $order */
        $order = $observer->getEvent()->getOrder();

        $order->setAgencyId($agencyId)
            ->setShopSellerId($sellerId)
            ->getExtensionAttributes()
            ->setAgencyId($agencyId)
            ->setShopSellerId($sellerId);
    }
}
