<?php

namespace Sway\AjaxWishlist\CustomerData;

use Magento\Wishlist\CustomerData\Wishlist as WishlistData;

class Wishlist extends WishlistData
{

    /**
     * @inheritdoc
     */
    public function getSectionData()
    {
        $counter = $this->getCounter();

        return [
            'counter' => $counter,
            'all_wishlist_items' => $counter ? $this->getAllItems()  : [],
            'items' => $counter ? $this->getItems() : [],
            'all_product_id' => $counter ? $this->getAllProductId() : []
        ];
    }

    /**
     * Get wishlist Items
     *
     * @return array
     */
    protected function getAllItems()
    {

        $collection = $this->wishlistHelper->getWishlistItemCollection();
        $collection->clear()
            ->setInStockFilter(true)->setOrder('added_at');

        $items = [];
        foreach ($collection as $wishlistItem) {
            $product = $wishlistItem->getProduct();
            $items[$product->getId()] = $wishlistItem;
        }
        return $items;
    }


    /**
     * Get list product Id
     *
     * @return array
     */
    protected function getAllProductId()
    {

        $collection = $this->wishlistHelper->getWishlistItemCollection();
        $collection->clear()
            ->setInStockFilter(true)->setOrder('added_at');

        $items = [];
        foreach ($collection as $wishlistItem) {
            $product = $wishlistItem->getProduct();
            $items[] = (int)$product->getId();
        }
        return $items;
    }
}
