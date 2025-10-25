<?php
declare(strict_types=1);

namespace Sway\VNPAY\Helper;

use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;

/**
 * Class Sway\Vnpay\Helper\Config
 */
class Config extends \Magento\Framework\App\Helper\AbstractHelper
{
    const DEFAULT_CURRENCY_CODE = 'VND';

    const DEFAULT_CURRENCY_LOCALE = 'vn';

    const VNP_TMN_CODE = 'payment/vnpay/tmn_code';

    const PAYMENT_MODE = 'payment/vnpay/sandbox_mode';

    const VNP_HASH_SECRET = 'payment/vnpay/hash_code';

    const XPATH_PAYMENT_URL = 'payment/vnpay/payment_url_live';

    const XPATH_SANDBOX_PAYMENT_URL = 'payment/vnpay/payment_url_sandbox';

    const XPATH_MINIMUM_ORDER_AMOUNT = 'payment/vnpay/min_order_amount';
    const CANCEL_ORDER_AFTER = 'payment/vnpay/cancel_order_after';

    const SANDBOX_URL_DEFAULT = 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html';

    const PRODUCTION_URL_DEFAULT = 'https://pay.vnpay.vn/vpcpay.html';

    const XPATH_BASE_URL = 'payment/vnpay/api_base_url';

    const REFUND_API_PATH = '/merchant_webapi/api/transaction';

    const VNP_VERSION = '2.1.0';

    /**
     * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
     * @param Context $context
     */
    public function __construct(
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        Context $context
    ) {
        $this->scopeConfig = $scopeConfig;
        parent::__construct($context);
    }

    /**
     * GetConfig
     *
     * @param  string $path
     * @return mixed
     */
    protected function getConfig($path, $storeId = null)
    {
        return $this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * get vpc_version
     * @return string
     */
    public function getVnpVersion()
    {
        return self::VNP_VERSION;
    }

    /**
     * @return bool
     */
    public function isSandBoxMode()
    {
        return (bool) $this->getConfig(self::PAYMENT_MODE);
    }

    /**
     * @return mixed
     */
    public function getTmnCode()
    {
        $mode = $this->isSandBoxMode() ? 'sandbox' : 'live';

        return $this->getConfig(self::VNP_TMN_CODE . "_$mode");
    }

    /**
     * @return mixed
     */
    public function getSecretKey()
    {
        $mode = $this->isSandBoxMode() ? 'sandbox' : 'live';
        return $this->getConfig(self::VNP_HASH_SECRET . "_$mode");
    }

    /**
     * @return string
     */
    public function getPaymentUrl()
    {
        return trim($this->isSandBoxMode() ? $this->_getSandboxPaymentUrl() : $this->_getPaymentUrlProduction());
    }

    /**
     * @return mixed|string
     */
    protected function _getSandboxPaymentUrl()
    {
        return $this->getConfig(self::XPATH_SANDBOX_PAYMENT_URL) ?: self::SANDBOX_URL_DEFAULT;
    }

    /**
     * @return mixed|string
     */
    protected function _getPaymentUrlProduction()
    {
        return $this->getConfig(self::XPATH_PAYMENT_URL) ?: self::PRODUCTION_URL_DEFAULT;
    }

    /**
     * @return string
     */
    public function getReturnUrl()
    {
        return $this->_urlBuilder->getUrl('paymentvnpay/order/pay');
    }

    /**
     * @return string
     */
    public function getCurrencyCode()
    {
        return self::DEFAULT_CURRENCY_CODE;
    }

    /**
     * @return string
     */
    public function getLocale()
    {
        return self::DEFAULT_CURRENCY_LOCALE;
    }

    /**
     * @return string
     */
    public function getBaseUrl()
    {
        return $this->isSandBoxMode() ? $this->getConfig(self::XPATH_BASE_URL . '_sandbox') :
            $this->getConfig(self::XPATH_BASE_URL . '_live');
    }

    /**
     * @return string
     */
    public function getRefundApiUrl()
    {
        $baseUrl = $this->getBaseUrl();
        $baseUrl = rtrim($baseUrl, '/');

        return $baseUrl . self::REFUND_API_PATH;
    }

    /**
     * @return mixed
     */
    public function getMinimumOrderAmount()
    {
        return $this->getConfig(self::XPATH_MINIMUM_ORDER_AMOUNT);
    }

    /**
     * @return mixed
     */
    public function getCancelOrderAfter()
    {
        return $this->getConfig(self::CANCEL_ORDER_AFTER);
    }
}
