<?php
declare(strict_types=1);

namespace Sway\Marketplace\Api;

/**
 * Interface Sway\Marketplace\Api\ShopInterface
 */
interface ShopInterface
{
    /**
     * @param int|string $shopId
     * @param int|string $customerId
     * @return mixed
     */
    public function follow($shopId, $customerId);

    /**
     * @param int|string $shopId
     * @param int|string $customerId
     * @return mixed
     */
    public function unFollow($shopId, $customerId);
}
