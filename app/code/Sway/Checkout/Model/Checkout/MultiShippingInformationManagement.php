<?php
declare(strict_types=1);

namespace Sway\Checkout\Model\Checkout;

use Magento\Framework\Exception\LocalizedException;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\Quote;
use Sway\Checkout\Api\MultiShippingInformationManagementInterface;

/**
 * Class Sway\Checkout\Model\Checkout\MultiShippingInformationManagement
 */
class MultiShippingInformationManagement implements MultiShippingInformationManagementInterface
{
    /**
     * @var CartRepositoryInterface
     */
    private $quoteRepository;

    /**
     * @param CartRepositoryInterface $quoteRepository
     */
    public function __construct(
        CartRepositoryInterface $quoteRepository,
    ) {
        $this->quoteRepository = $quoteRepository;
    }

    /**
     * @param \Magento\Quote\Model\Quote $quote
     * @param string|int $quoteItemId
     * @param string|int $addressId
     * @return MultiShippingInformationManagementInterface
     * @throws LocalizedException
     */
    public function saveQuoteItemAddressByAddressId($quote, $quoteItemId, $addressId, $save = true)
    {
        /** @var \Magento\Quote\Model\Quote\Item $quoteItem */
        $quoteItem = $quote->getItemById($quoteItemId);
        if (!$quoteItem) {
            return $this;
        }
        $quoteItem->setSelectedShippingAddressId($addressId);
        if ($save) {
            $this->quoteRepository->save($quote);
        }

        return $this;
    }

    /**
     * @param Quote $quote
     * @param string|int $quoteItemId
     * @param string $methodCode
     * @param string $carrierCode
     * @return MultiShippingInformationManagementInterface
     */
    public function saveQuoteItemShippingMethod($quote, $quoteItemId, $methodCode, $carrierCode, $save = true)
    {
        /** @var \Magento\Quote\Model\Quote\Item $quoteItem */
        $quoteItem = $quote->getItemById($quoteItemId);
        if (!$quoteItem) {
            return $this;
        }
        $quoteItem->setSelectedShippingMethod($methodCode)
            ->setSelectedShippingCarrierCode($carrierCode);

        if ($quoteItem->getData('sway_allow_shipping_methods_rates')) {
            $rates = json_decode($quoteItem->getData('sway_allow_shipping_methods_rates'));
            if (is_array($rates) && count($rates) > 0) {
                foreach ($rates as $rate) {
                    if ($rate->carrier_code === $carrierCode) {
                        $quoteItem->setData('shipping_amount', $rate->price_incl_tax);
                        $quoteItem->setData('shipping_fee', 0);
                    }
                }
            }
        }

        if ($save) {
            $this->quoteRepository->save($quote);
        }

        return $this;
    }

    /**
     * @param \Magento\Quote\Model\Quote $quote
     * @param string|int $quoteItemId
     * @param string|int $addressId
     * @return MultiShippingInformationManagementInterface
     * @throws LocalizedException
     */
    public function saveQuoteItemAddressByAddressIdApi($quote, $quoteItemId, $addressId, $save = true)
    {
        /** @var \Magento\Quote\Model\Quote\Item $quoteItem */
        $quoteItem = $quote->getItemById($quoteItemId);
        if (!$quoteItem) {
            return $this;
        }
        $quoteItem->setSelectedShippingAddressId($addressId);
        if ($save) {
            $quoteItem->save();
        }

        return $this;
    }

    /**
     * @param Quote $quote
     * @param string|int $quoteItemId
     * @param string $methodCode
     * @param string $carrierCode
     * @return MultiShippingInformationManagementInterface
     */
    public function saveQuoteItemShippingMethodApi($quote, $quoteItemId, $methodCode, $carrierCode, $save = true)
    {
        /** @var \Magento\Quote\Model\Quote\Item $quoteItem */
        $quoteItem = $quote->getItemById($quoteItemId);
        if (!$quoteItem) {
            return $this;
        }
        $quoteItem->setSelectedShippingMethod($methodCode)
            ->setSelectedShippingCarrierCode($carrierCode);

        if ($quoteItem->getData('sway_allow_shipping_methods_rates')) {
            $rates = json_decode($quoteItem->getData('sway_allow_shipping_methods_rates'));
            if (is_array($rates) && count($rates) > 0) {
                foreach ($rates as $rate) {
                    if ($rate->carrier_code === $carrierCode) {
                        $quoteItem->setData('shipping_amount', $rate->price_incl_tax);
                        $quoteItem->setData('shipping_fee', 0);
                    }
                }
            }
        }

        if ($save) {
            $quoteItem->save();
        }

        return $this;
    }
}
