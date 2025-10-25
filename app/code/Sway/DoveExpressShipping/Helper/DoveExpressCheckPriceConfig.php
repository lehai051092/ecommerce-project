<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Helper;

use Amasty\CheckoutCore\Model\Config;
use Amasty\CheckoutCore\Model\FieldsDefaultProvider;
use Magento\Customer\Api\Data\AddressInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Webapi\ServiceOutputProcessor;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Address;
use Magento\Store\Model\ScopeInterface;
use Amasty\CheckoutCore\Model\Quote\Shipping\AddressMethods;

class DoveExpressCheckPriceConfig extends AbstractHelper
{
    /**
     * @var AddressMethods
     */
    protected $addressMethods;

    /**
     * @var ServiceOutputProcessor
     */
    protected $outputProcessor;

    /**
     * @var FieldsDefaultProvider
     */
    protected $defaultProvider;

    /**
     * @var Config
     */
    protected $checkoutConfig;

    /**
     * @param Context $context
     * @param AddressMethods $addressMethods
     * @param ServiceOutputProcessor $outputProcessor
     * @param FieldsDefaultProvider $defaultProvider
     * @param Config $checkoutConfig
     */
    public function __construct(
        Context $context,
        AddressMethods $addressMethods,
        ServiceOutputProcessor $outputProcessor,
        FieldsDefaultProvider $defaultProvider,
        Config $checkoutConfig
    ) {
        parent::__construct($context);
        $this->addressMethods = $addressMethods;
        $this->outputProcessor = $outputProcessor;
        $this->defaultProvider = $defaultProvider;
        $this->checkoutConfig = $checkoutConfig;
    }

    /**
     * @param $key
     * @param null $storeId
     * @return mixed
     */
    protected function getConfig($key, $storeId = null)
    {
        $key = 'carriers/dove_express_check_price/' . $key;
        return $this->scopeConfig->getValue($key, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * @return mixed
     */
    public function isActive()
    {
        return $this->getConfig('active');
    }

    /**
     * @param
     * @return mixed
     */
    public function getApiEndpoint()
    {
        return $this->getConfig('api_endpoint');
    }

    /**
     * @return mixed
     */
    public function getWorkArea()
    {
        return $this->getConfig('work_area');
    }

    /**
     * @return mixed
     */
    public function getPaymentMethod()
    {
        return $this->getConfig('payment_method');
    }

    /**
     * @return array|object
     */
    public function getShippingMethodsDefault($quote)
    {
        $methods = $this->addressMethods->getShippingMethods($this->getShippingAddress($quote));
        return $this->outputProcessor->convertValue(
            $methods,
            '\Magento\Quote\Api\Data\ShippingMethodInterface[]'
        );
    }

    /**
     * Resolve quote shipping address.
     *
     * @param Quote $quote
     *
     * @return Address
     */
    public function getShippingAddress($quote)
    {
        if ($quote->getCustomerId() && $shippingAddress = $this->getCustomerShippingAddress($quote)) {
            return $shippingAddress;
        }

        /** @var Address $shippingAddress */
        $shippingAddress = $quote->getShippingAddress();
        if ($shippingAddress->getId() && $shippingAddress->getCountryId()) {
            return $shippingAddress;
        }

        $shippingAddress->addData($this->defaultProvider->getDefaultData());
        if (!$shippingAddress->getCountryId()) {
            $shippingAddress->setCountryId($this->checkoutConfig->getDefaultCountryId());
        }

        return $shippingAddress;
    }

    /**
     * Check quote shipping address
     * convert customer address into shipping if quote shipping is not selected.
     * false if customer doesn't have any address.
     *
     * @param Quote $quote
     *
     * @return Address|false
     */
    public function getCustomerShippingAddress($quote)
    {
        $shippingAddress = $quote->getShippingAddress();
        if ($shippingAddress->getId() && $shippingAddress->getCustomerAddressId()) {
            return $shippingAddress;
        }

        $customerAddress = $this->getCustomerAddress($quote->getCustomer());

        if (!$customerAddress) {
            return false;
        }

        $addressByCustomer = $quote->getShippingAddressByCustomerAddressId($customerAddress->getId());
        if ($addressByCustomer) {
            $quote->setShippingAddress($addressByCustomer);

            return $addressByCustomer;
        }

        $shippingAddress->importCustomerAddressData($customerAddress);

        return $shippingAddress;
    }

    /**
     * Get default of first customer address.
     *
     * @param CustomerInterface $customer
     *
     * @return AddressInterface|false
     */
    public function getCustomerAddress($customer)
    {
        $customer->getDefaultShipping();
        $addresses = $customer->getAddresses();
        if (empty($addresses)) {
            return false;
        }

        foreach ($addresses as $customerAddress) {
            if ($customerAddress->isDefaultShipping()) {
                return $customerAddress;
            }
        }

        return reset($addresses);
    }
}
