<?php

namespace Sway\SplitOrder\Model;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Customer\Api\Data\GroupInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Session\Generic;
use Magento\Quote\Api\CartManagementInterface;
use Sway\Checkout\Helper\Data;
use Sway\SplitOrder\Api\ExtensionAttributesInterface;
use Sway\SplitOrder\Api\QuoteHandlerInterface;
use Sway\SplitOrder\Helper\Data as HelperData;

/**
 * Class QuoteHandler
 * Responsible to build some methods from the quote.
 */
class QuoteHandler implements QuoteHandlerInterface
{
    /**
     * @var CheckoutSession
     */
    private $checkoutSession;

    /**
     * @var HelperData
     */
    private $helperData;

    /**
     * @var ExtensionAttributesInterface
     */
    private $extensionAttributes;

    /**
     * @var \Magento\Framework\Session\Generic
     */
    private $coreSession;

    /**
     * @var \Magento\Catalog\Api\ProductRepositoryInterface
     */
    private $productRepository;

    /**
     * @var Data
     */
    private $swayCheckoutHelper;

    /**
     * QuoteHandler constructor.
     * @param Data $swayCheckoutHelper
     * @param ProductRepositoryInterface $productRepository
     * @param CheckoutSession $checkoutSession
     * @param HelperData $helperData
     * @param ExtensionAttributesInterface $extensionAttributes
     * @param Generic $coreSession
     */
    public function __construct(
        \Sway\Checkout\Helper\Data $swayCheckoutHelper,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        CheckoutSession $checkoutSession,
        HelperData $helperData,
        ExtensionAttributesInterface $extensionAttributes,
        \Magento\Framework\Session\Generic $coreSession
    ) {
        $this->swayCheckoutHelper = $swayCheckoutHelper;
        $this->productRepository = $productRepository;
        $this->checkoutSession = $checkoutSession;
        $this->helperData = $helperData;
        $this->extensionAttributes = $extensionAttributes;
        $this->coreSession = $coreSession;
    }

    /**
     * @inheritdoc
     */
    public function normalizeQuotes($quote)
    {
        if (!$this->helperData->isActive()) {
            return false;
        }

        $groups = [];

        /** @var \Magento\Quote\Model\Quote\Item $item */
        foreach ($quote->getAllVisibleItems() as $item) {
            $splitKey = $this->getSplitKey($item);
            $groups[$splitKey][] = $item;
        }
        return $groups;
    }

    /**
     * @param \Magento\Quote\Model\Quote\Item $item
     * @return string
     * @throws NoSuchEntityException
     */
    protected function getSplitKey($item)
    {
        $splitKeys = [];
        /** @var \Magento\Catalog\Model\Product $product */
        $product = $this->productRepository->getById($item->getProduct()->getId());

        if ($this->helperData->splitByProductAttribute()) {
            $productAttributes = $this->helperData->getAttributes();
            foreach ($productAttributes as $attribute) {
                $splitKeys[] = sprintf('%s-%s', $attribute, $this->getProductAttributes($product, $attribute));
            }
        }
        if ($this->helperData->isSplitByProductLocation()) {
            $location = $this->swayCheckoutHelper->getItemLocation($item);
            $locationId = $location ? $location->getId() : 0;
            $splitKeys[] = sprintf('location-%s', $locationId);
        }

        if ($this->helperData->isSplitByShippingAddress()) {
            $splitKeys[] = sprintf('sp_address-%s', (int) $item->getSelectedShippingAddressId());
        }

        if ($this->helperData->isSplitByShippingMethod()) {
            $carrierCode = $item->getSelectedShippingCarrierCode();
            $methodCode = $item->getSelectedShippingMethod();
            $splitKeys[] = sprintf('%s_%s', $methodCode, $carrierCode);
        }

        $splitKeys[] = sprintf('item_%s', $item->getId());
        $splitKeys = implode('_', $splitKeys);

        return $splitKeys ?: 0;

    }

    /**
     * @inheritdoc
     */
    public function getProductAttributes($product, $attributeCode)
    {
        $extensionAttribute = $this->extensionAttributes->loadValue($product, $attributeCode);
        if ($extensionAttribute !== false) {
            return $extensionAttribute;
        }
        $attributeObject = $product->getResource()->getAttribute($attributeCode);
        $attributeValue = $attributeObject->getFrontend()->getValue($product);
        if ($attributeValue instanceof \Magento\Framework\Phrase) {
            return $attributeValue->__toString();
        }
        return $attributeValue;
    }

    /**
     * @inheritdoc
     */
    public function collectAddressesData($quote)
    {
        $billing = $quote->getBillingAddress()->getData();
        unset($billing['id']);
        unset($billing['quote_id']);

        $shipping = $quote->getShippingAddress()->getData();
        unset($shipping['id']);
        unset($shipping['quote_id']);

        return [
            'payment' => $quote->getPayment()->getMethod(),
            'billing' => $billing,
            'shipping' => $shipping
        ];
    }

    /**
     * @inheritdoc
     */
    public function setCustomerData($quote, $split)
    {
        $split->setStoreId($quote->getStoreId());
        $split->setCustomer($quote->getCustomer());
        $split->setCustomerIsGuest($quote->getCustomerIsGuest());

        if ($quote->getCheckoutMethod() === CartManagementInterface::METHOD_GUEST) {
            $split->setCustomerId(null);
            $split->setCustomerEmail($quote->getBillingAddress()->getEmail());
            $split->setCustomerIsGuest(true);
            $split->setCustomerGroupId(GroupInterface::NOT_LOGGED_IN_ID);
        }
        return $this;
    }

    /**
     * @inheritdoc
     */
    public function populateQuote($quotes, $split, $items, $addresses, $payment)
    {
        $this->recollectTotal($quotes, $items, $split, $addresses);
        // Set payment method.
        $this->setPaymentMethod($split, $addresses['payment'], $payment);

        return $this;
    }

    /**
     * @inheritdoc
     */
    public function recollectTotal($quotes, $items, $quote, $addresses)
    {
        $tax = 0.0;
        $discount = 0.0;
        $finalPrice = 0.0;

        foreach ($items as $item) {
            // Retrieve values.
            $tax += $item->getData('tax_amount');
            $discount += $item->getData('discount_amount');

            $finalPrice += ($item->getPrice() * $item->getQty());
        }

        // Set addresses.
        $quote->getBillingAddress()->setData($addresses['billing']);
        $quote->getShippingAddress()->setData($addresses['shipping']);

        // Add shipping amount if product is not virtual.
        $shipping = $this->shippingAmount($quotes, $quote);

        // Recollect totals into the quote.
        foreach ($quote->getAllAddresses() as $address) {
            // Build grand total.
            $grandTotal = (($finalPrice + $shipping + $tax) - $discount);

            $address->setBaseSubtotal($finalPrice);
            $address->setSubtotal($finalPrice);
            $address->setDiscountAmount($discount);
            $address->setTaxAmount($tax);
            $address->setBaseTaxAmount($tax);
            $address->setBaseGrandTotal($grandTotal);
            $address->setGrandTotal($grandTotal);
        }
        return $this;
    }

    /**
     * @inheritdoc
     */
    public function shippingAmount($quotes, $quote, $total = 0.0)
    {
        // Add shipping amount if product is not virtual.
        if ($quote->hasVirtualItems() === true) {
            return $total;
        }
        $shippingTotals = $quote->getShippingAddress()->getShippingAmount();

        // If not, set shipping to one order only.
        if (!$this->helperData->getShippingSplit()) {
            static $process = 1;

            if ($process > 1) {
                // Set zero price to next orders.
                $quote->getShippingAddress()->setShippingAmount($total);
                return $total;
            }
            $process ++;

            return $shippingTotals;
        }
        if ($shippingTotals > 0) {
            // Divide shipping to each order.
            $total = (float) ($shippingTotals / count($quotes));
            $quote->getShippingAddress()->setShippingAmount($total);
        }
        return $total;
    }

    /**
     * @inheritdoc
     */
    public function setPaymentMethod($split, $payment, $paymentMethod)
    {
        $split->getPayment()->setMethod($payment);

        if ($paymentMethod) {
            $split->getPayment()->setQuote($split);
            $data = $paymentMethod->getData();
            $split->getPayment()->importData($data);
        }
        return $this;
    }

    /**
     * @inheritdoc
     */
    public function defineSessions($split, $order, $orderIds)
    {
        $this->checkoutSession->getQuote()->setIsMultiShipping(1);
        $this->checkoutSession->setLastQuoteId($split->getId());
        $this->checkoutSession->setLastSuccessQuoteId($split->getId());
        $this->checkoutSession->setLastOrderId($order->getId());
        $this->checkoutSession->setLastRealOrderId($order->getIncrementId());
        $this->checkoutSession->setLastOrderStatus($order->getStatus());
        $this->checkoutSession->setOrderIds($orderIds);
        $this->checkoutSession->setLastOrderIds($orderIds);

        $this->coreSession->setOrderIds($orderIds);
        $this->coreSession->setLastQuoteId($split->getId());
        $this->coreSession->setLastOrderId($order->getId());

        return $this;
    }
}
