<?php
declare(strict_types=1);

namespace Sway\Checkout\Model\Quote;

use Amasty\CheckoutCore\Model\Config;
use Amasty\CheckoutCore\Model\FieldsDefaultProvider;
use Amasty\CheckoutCore\Model\Quote\Shipping;
use Amasty\CheckoutCore\Model\Quote\Shipping\AddressMethods;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Webapi\ServiceOutputProcessor;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\CartTotalRepositoryInterface;
use Magento\Quote\Api\PaymentMethodManagementInterface;
use Magento\Quote\Model\Quote;
use Sway\DoveExpressShipping\Model\Rest\Common\CustomerBasedPricingHandler;
use Sway\Marketplace\Helper\Data;

class CheckoutInitialization extends \Amasty\CheckoutCore\Model\Quote\CheckoutInitialization
{
    /**
     * @var Shipping\AddressMethods
     */
    private $addressMethods;

    /**
     * @var ServiceOutputProcessor
     */
    private $outputProcessor;

    /**
     * @var CustomerBasedPricingHandler
     */
    private $customerBasedPricingHandler;

    /**
     * @var \Sway\Marketplace\Helper\Data
     */
    private $mkHelper;

    /**
     * @param Config $checkoutConfig
     * @param FieldsDefaultProvider $defaultProvider
     * @param ServiceOutputProcessor $outputProcessor
     * @param CartRepositoryInterface $quoteRepository
     * @param AddressMethods $addressMethods
     * @param PaymentMethodManagementInterface $paymentMethodList
     * @param CartTotalRepositoryInterface $cartTotalsRepository
     * @param CustomerBasedPricingHandler $customerBasedPricingHandler
     * @param Data $mkHelper
     */
    public function __construct(
        Config $checkoutConfig,
        FieldsDefaultProvider $defaultProvider,
        ServiceOutputProcessor $outputProcessor,
        CartRepositoryInterface $quoteRepository,
        Shipping\AddressMethods $addressMethods,
        PaymentMethodManagementInterface $paymentMethodList,
        CartTotalRepositoryInterface $cartTotalsRepository,
        CustomerBasedPricingHandler $customerBasedPricingHandler,
        \Sway\Marketplace\Helper\Data $mkHelper
    ) {
        parent::__construct(
            $checkoutConfig,
            $defaultProvider,
            $outputProcessor,
            $quoteRepository,
            $addressMethods,
            $paymentMethodList,
            $cartTotalsRepository
        );

        $this->addressMethods = $addressMethods;
        $this->outputProcessor = $outputProcessor;
        $this->customerBasedPricingHandler = $customerBasedPricingHandler;
        $this->mkHelper = $mkHelper;
    }

    /**
     * Get shipping
     *
     * @param Quote $quote
     *
     * @return array|object
     * @throws LocalizedException
     */
    public function getShippingMethods($quote)
    {
        $methods = $this->addressMethods->getShippingMethods($this->getShippingAddress($quote));
        $methods = $this->outputProcessor->convertValue(
            $methods,
            '\Magento\Quote\Api\Data\ShippingMethodInterface[]'
        );
        return $methods;
//        $methodsNew = [];
//
//        foreach ($quote->getAllVisibleItems() as $quoteItem) {
//            if (!$quoteItem || $quoteItem->getIsVirtual()) {
//                throw new NoSuchEntityException(__('Invalid Quote Item'));
//            }
//
//            if ($quoteItem->getData('sway_dove_express_pickup_store') != 0) {
//                $swayDoveExpressPickupStore = $quoteItem->getData('sway_dove_express_pickup_store');
//            } elseif ($quoteItem->getProduct()->getData("sway_dove_express_pickup_store")) {
//                $swayDoveExpressPickupStore = $quoteItem->getProduct()->getData('sway_dove_express_pickup_store');
//            } else {
//                $sellerId = $this->mkHelper->getSellerIdByProductId($quoteItem->getProduct()->getId());
//                $seller = $this->mkHelper->getSellerDataBySellerId($sellerId)->getLastItem();
//                $swayDoveExpressPickupStore = $seller->getData('store_pickup');
//            }
//            $selectedShippingAddressId = $quoteItem->getData('selected_shipping_address_id');
////            $swayDoveExpressPickupStore = ($quoteItem->getData('sway_dove_express_pickup_store') != 0) ? $quoteItem->getData('sway_dove_express_pickup_store') : $seller->getData('store_pickup');
//            if ($selectedShippingAddressId && $swayDoveExpressPickupStore && count($methods) > 0) {
//                $methodsNew{} = $this->customerBasedPricingHandler->calculatePriceForCustomer([
//                    'selectedShippingAddressId' => $selectedShippingAddressId,
//                    'swayDoveExpressPickupStore' => $swayDoveExpressPickupStore,
//                    'quoteItem' => $quoteItem,
//                    'rates' => $methods
//                ]);
//            }
//        }

//        return (count($methodsNew) > 0) ? $methodsNew : $methods;
    }
}
