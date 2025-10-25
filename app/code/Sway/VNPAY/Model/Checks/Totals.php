<?php
declare(strict_types=1);

namespace Sway\VNPAY\Model\Checks;

use Magento\Payment\Model\Checks\SpecificationInterface;
use Magento\Payment\Model\MethodInterface;
use Magento\Quote\Model\Quote;
use Sway\VNPAY\Model\VNPAY;

class Totals implements SpecificationInterface
{
    /**
     * @var \Sway\VNPAY\Helper\Config
     */
    private $config;

    /**
     * @param \Sway\VNPAY\Helper\Config $config
     */
    public function __construct(
        \Sway\VNPAY\Helper\Config $config
    ) {
        $this->config = $config;
    }

    /**
     * Check whether payment method is applicable to quote
     * Purposed to allow use in controllers some logic that was implemented in blocks only before
     *
     * @param MethodInterface $paymentMethod
     * @param \Magento\Quote\Model\Quote $quote
     * @return bool
     */
    public function isApplicable(MethodInterface $paymentMethod, Quote $quote)
    {
        if($paymentMethod->getCode() == VNPAY::PAYMENT_METHOD_VNPAY_CODE &&
            (float) $quote->getGrandTotal() < (float) $this->config->getMinimumOrderAmount()
        ) {
            return false;
        }
        return true;
    }
}
