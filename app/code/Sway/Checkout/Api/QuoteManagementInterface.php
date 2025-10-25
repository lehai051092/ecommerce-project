<?php
declare(strict_types=1);

namespace Sway\Checkout\Api;

interface QuoteManagementInterface
{
    /**
     * @param string $cartId
     * @param string $quoteItemId
     * @return \Magento\Customer\Api\Data\AddressInterface[]
     */
    public function getAvailableAddress($cartId, $quoteItemId);
}
