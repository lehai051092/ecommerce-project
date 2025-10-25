<?php

namespace Sway\VNPAY\Model;

use Magento\Directory\Helper\Data as DirectoryHelper;
use Magento\Framework\Exception\LocalizedException;

/**
 * Class Sway\VNPAY\Model\VNPAY
 */
class VNPAY extends \Magento\Payment\Model\Method\AbstractMethod
{
    const PAYMENT_METHOD_VNPAY_CODE = 'vnpay';

    /**
     * @var bool
     */
    protected $_isInitializeNeeded = true;

    /**
     * Payment method code
     *
     * @var string
     */
    protected $_code = self::PAYMENT_METHOD_VNPAY_CODE;

    /**
     * Availability option
     *
     * @var bool
     */
    protected $_isOffline = false;

    /**
     * @var bool
     */
    protected $_canRefund = true;

    /**
     * @var bool
     */
    protected $_canRefundInvoicePartial = false;

    /**
     * @var bool
     */
    protected $_isGateway = true;

    /**
     * @var bool
     */
    protected $_canCapture = true;

    /**
     * @var string
     */
    protected $_infoBlockType = \Sway\VNPAY\Block\Info\VNPAY::class;

    /**
     * @var Checkout
     */
    protected $checkout;

    public function __construct(
        \Sway\VNPAY\Model\Checkout $checkout,
        \Magento\Framework\Model\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\Api\ExtensionAttributesFactory $extensionFactory,
        \Magento\Framework\Api\AttributeValueFactory $customAttributeFactory,
        \Magento\Payment\Helper\Data $paymentData,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Payment\Model\Method\Logger $logger,
        \Magento\Framework\Model\ResourceModel\AbstractResource $resource = null,
        \Magento\Framework\Data\Collection\AbstractDb $resourceCollection = null,
        array $data = [],
        DirectoryHelper $directory = null
    ) {
        $this->checkout = $checkout;
        parent::__construct(
            $context,
            $registry,
            $extensionFactory,
            $customAttributeFactory,
            $paymentData,
            $scopeConfig,
            $logger,
            $resource,
            $resourceCollection,
            $data,
            $directory
        );
    }

    /**
     * canRefund
     */
    public function canRefund(): bool
    {
        return true;
    }

    /**
     * refund
     * @throws LocalizedException
     */
    public function refund(\Magento\Payment\Model\InfoInterface $payment, $amount)
    {
        $this->checkout->refund($payment, $amount);

        return $this;
    }
}
