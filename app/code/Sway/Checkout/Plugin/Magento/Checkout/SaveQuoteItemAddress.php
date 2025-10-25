<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\Checkout\Plugin\Magento\Checkout;

use Magento\Checkout\Api\Data\ShippingInformationInterface;
use Magento\Checkout\Api\ShippingInformationManagementInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Sway\Checkout\Api\MultiShippingInformationManagementInterface;

/**
 * Class Sway\Checkout\Plugin\Magento\Checkout\SaveQuoteItemAddress
 */
class SaveQuoteItemAddress
{
    /**
     * @var MultiShippingInformationManagementInterface
     */
    private $multiShippingInformationManagement;

    /**
     * @var \Magento\Quote\Api\CartRepositoryInterface
     */
    private $quoteRepository;

    /**
     * @param MultiShippingInformationManagementInterface $multiShippingInformationManagement
     * @param CartRepositoryInterface $quoteRepository
     */
    public function __construct(
        \Sway\Checkout\Api\MultiShippingInformationManagementInterface $multiShippingInformationManagement,
        \Magento\Quote\Api\CartRepositoryInterface $quoteRepository
    ) {
        $this->multiShippingInformationManagement = $multiShippingInformationManagement;
        $this->quoteRepository = $quoteRepository;
    }

    /**
     * @param  ShippingInformationManagementInterface $subject
     * @param  $cartId
     * @param  ShippingInformationInterface $addressInformation
     * @return array
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function beforeSaveAddressInformation(
        ShippingInformationManagementInterface $subject,
        $cartId,
        ShippingInformationInterface $addressInformation
    ) {
        if (!$addressInformation->getShippingAddress()) {
            return [$cartId, $addressInformation];
        }
        $quoteItemId = $addressInformation->getExtensionAttributes()->getQuoteItemId();
        /** @var \Magento\Quote\Model\Quote $quote */
        $quote = $this->quoteRepository->get($cartId);
        $addressId = $addressInformation->getShippingAddress()->getCustomerAddressId();

        if ($addressId) {
            $this->multiShippingInformationManagement->saveQuoteItemAddressByAddressId(
                $quote,
                $quoteItemId,
                $addressInformation->getShippingAddress()->getCustomerAddressId(),
                false
            );
        }

        if ($addressInformation->getShippingMethodCode() && $addressInformation->getShippingCarrierCode()) {
            $this->multiShippingInformationManagement->saveQuoteItemShippingMethod(
                $quote,
                $quoteItemId,
                $addressInformation->getShippingMethodCode(),
                $addressInformation->getShippingCarrierCode(),
                false
            );
        }
        $this->quoteRepository->save($quote);
        return [$cartId, $addressInformation];
    }
}
