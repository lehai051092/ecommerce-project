<?php

namespace Sway\Wishlist\Model\ResourceModel;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Event\ManagerInterface;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Wishlist\Controller\WishlistProviderInterface;
use Magento\Wishlist\Model\WishlistFactory;
use Sway\Wishlist\Api\WishlistManagementInterface;

class WishlistManagement implements WishlistManagementInterface
{
    protected $wishlistProvider;

    protected $productRepository;

    protected $wishlistFactory;

    protected $eventManager;

    protected $request;

    public function __construct(
        WishlistProviderInterface $wishlistProvider,
        ProductRepositoryInterface $productRepository,
        WishlistFactory $wishlistFactory,
        ManagerInterface $eventManager,
        Request $request
    ) {
        $this->wishlistProvider = $wishlistProvider;
        $this->productRepository = $productRepository;
        $this->wishlistFactory = $wishlistFactory;
        $this->eventManager = $eventManager;
        $this->request = $request;
    }

    public function addItem($customerId)
    {
        $data = $this->request->getBodyParams();
        $sku = $data['sku'] ?? null;
        $product = $this->productRepository->get($sku);

        $wishlist = $this->wishlistFactory->create();
        $wishlist->loadByCustomerId($customerId, true);

        if (!$wishlist->getId() || $wishlist->getCustomerId() != $customerId) {
            return false;
        }

        $result = $wishlist->addNewItem($product);
        if (is_string($result)) {
            return false;
        }

        $wishlist->save();
        $this->eventManager->dispatch(
            'wishlist_add_product',
            ['wishlist' => $wishlist, 'product' => $product, 'item' => $result]
        );

        return true;
    }

    public function removeItem($sku, $customerId)
    {
        $wishlist = $this->wishlistFactory->create();
        $wishlist->loadByCustomerId($customerId, true);

        if (!$wishlist->getId() || $wishlist->getCustomerId() != $customerId) {
            return false;
        }
        $product = $this->productRepository->get($sku);
        $items = $wishlist->getItemCollection();

        if (!$product->getId() || !$items->getSize()) {
            return false;
        }
        foreach ($items as $item) {
            if ($item->getProductId() == $product->getId()) {
                $item->delete();
                $wishlist->save();
                return true;
            }
        }
        return false;
    }
}
