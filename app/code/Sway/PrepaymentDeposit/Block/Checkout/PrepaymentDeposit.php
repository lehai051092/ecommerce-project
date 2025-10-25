<?php
declare(strict_types=1);

namespace Sway\PrepaymentDeposit\Block\Checkout;

use Magento\Checkout\Block\Checkout\LayoutProcessorInterface;

/**
 * Class Sway\PrepaymentDeposit\Block\Checkout\PrepaymentDeposit
 */
class PrepaymentDeposit implements LayoutProcessorInterface
{
    public function process($jsLayout)
    {
        return $jsLayout;
    }
}
