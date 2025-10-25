<?php

namespace Sway\Wishlist\Api;

interface WishlistManagementInterface
{
    /**
     * Add product to wishlist api
     *
     * @param string $customerId
     * @return boolean
     */
    public function addItem($customerId);

    /**
     * Remove product from wishlist api
     *
     * @param string $sku
     * @param string $customerId
     * @return boolean
     */
    public function removeItem($sku, $customerId);
}
