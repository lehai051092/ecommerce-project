<?php
declare(strict_types=1);

namespace Sway\PrepaymentDeposit\Model\Checks;

use Magento\Payment\Model\Checks\SpecificationInterface;
use Magento\Payment\Model\MethodInterface;
use Magento\Quote\Model\Quote;
use Sway\PrepaymentDeposit\Helper\Data;
use Sway\PrepaymentDeposit\Model\DepositCalculator;

/**
 * Class Sway\PrepaymentDeposit\Model\Checks\PrepaymentDepositAllowedMethod
 */
class PrepaymentDepositAllowedMethod implements SpecificationInterface
{
    /**
     * @var Data
     */
    private $helper;

    /**
     * @var DepositCalculator
     */
    private $depositCalculator;

    /**
     * @param DepositCalculator $depositCalculator
     * @param Data $helper
     */
    public function __construct(
        \Sway\PrepaymentDeposit\Model\DepositCalculator $depositCalculator,
        \Sway\PrepaymentDeposit\Helper\Data $helper
    ) {
        $this->depositCalculator = $depositCalculator;
        $this->helper = $helper;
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
        $deposit = $this->depositCalculator->calculate($quote);
        if($deposit && !in_array($paymentMethod->getCode(), $this->helper->getAllowPaymentMethods())) {
            return false;
        }
        return true;
    }
}
