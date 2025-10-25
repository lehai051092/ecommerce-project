<?php
declare(strict_types=1);

namespace Sway\PageBuilder\Model;

use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollection;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollection;

class ListRecommendedProducts
{
    /**
     * @var CustomerSession
     */
    private $customerSession;

    /**
     * @var ProductCollection
     */
    private $productCollectionFactory;

    /**
     * @var OrderCollection
     */
    private $orderCollectionFactory;

    /**
     * PromotionProducts constructor.
     * @param CustomerSession $customerSession
     * @param ProductCollection $productCollectionFactory
     * @param OrderCollection $orderCollectionFactory
     */
    public function __construct(
        CustomerSession $customerSession,
        ProductCollection $productCollectionFactory,
        OrderCollection $orderCollectionFactory
    ) {
        $this->customerSession = $customerSession;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->orderCollectionFactory = $orderCollectionFactory;
    }

    /**
     * @param $storeId
     * @param $productCount
     * @return CollectionFactory
     */
    public function getRecommendedProductsCollection($storeId, $productCount)
    {
        $productIds = [];
        $customerId = null;
        $orders = [];

        if ($this->IsCustomerLogin()) {
            $customerId = $this->customerSession->getCustomerId();
            $orders = $this->orderCollectionFactory->create($customerId)
                ->addAttributeToSelect('*');

            if ($orders->count() > 0) {
                foreach ($orders as $order) {
                    foreach ($order->getAllVisibleItems() as $item) {
                        $productIds[] = $item->getProductId();
                    }
                }
            } else {
                $orders = [];
            }
        }

        if (!$this->IsCustomerLogin() || !$customerId || count($orders) === 0) {
            $collection = $this->productCollectionFactory->create();
            $collection->addAttributeToSelect('*')->addStoreFilter($storeId);
            $productIds = $collection->getAllIds();
        }

        shuffle($productIds);
        $randomProductIds = array_slice($productIds, 0, $productCount);
        $randomProductCollection = $this->productCollectionFactory->create();
        $randomProductCollection
            ->addAttributeToSelect('*')
            ->addIdFilter($randomProductIds)
            ->setPageSize($productCount);

        return $randomProductCollection;
    }

    /**
     * @return bool
     */
    private function IsCustomerLogin()
    {
        return $this->customerSession->isLoggedIn();
    }
}
