<?php
declare(strict_types=1);

namespace Sway\OrderComments\Block\Checkout;

use Magento\Checkout\Block\Checkout\LayoutProcessorInterface;

/**
 * Class Sway\OrderComments\Block\Checkout\LayoutProcessor
 */
class LayoutProcessor implements LayoutProcessorInterface
{
    /**
     * @param  $jsLayout
     * @return array
     */
    public function process($jsLayout)
    {
        return $jsLayout;
    }
}
