<?php
declare(strict_types=1);

namespace Sway\Checkout\Api;

use Magento\Quote\Model\Quote;

/**
 * Interface Sway\Checkout\Api\MultiShippingInformationManagementInterface
 */
interface MultiShippingInformationManagementInterface
{
    /**
     * @param Quote $quote
     * @param string|int $quoteItemId
     * @param string|int $addressId
     * @param bool $save
     * @return MultiShippingInformationManagementInterface
     */
    public function saveQuoteItemAddressByAddressId($quote, $quoteItemId, $addressId, $save = true);

    /**
     * @param Quote $quote
     * @param string|int $quoteItemId
     * @param string $methodCode
     * @param string $carrierCode
     * @param bool $save
     * @return MultiShippingInformationManagementInterface
     */
    public function saveQuoteItemShippingMethod($quote, $quoteItemId, $methodCode, $carrierCode, $save = true);

    /**
     * @param Quote $quote
     * @param string|int $quoteItemId
     * @param string|int $addressId
     * @param bool $save
     * @return MultiShippingInformationManagementInterface
     */
    public function saveQuoteItemAddressByAddressIdApi ($quote, $quoteItemId, $addressId, $save = true);

    /**
     * @param Quote $quote
     * @param string|int $quoteItemId
     * @param string $methodCode
     * @param string $carrierCode
     * @param bool $save
     * @return MultiShippingInformationManagementInterface
     */
    public function saveQuoteItemShippingMethodApi($quote, $quoteItemId, $methodCode, $carrierCode, $save = true);
}
