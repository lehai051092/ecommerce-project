<?php
declare(strict_types=1);

namespace Sway\PrepaymentDeposit\ViewModel\Product;

use Magento\Framework\Pricing\PriceCurrencyInterface;
use Sway\PrepaymentDeposit\Helper\Data;

/**
 * Class Sway\PrepaymentDeposit\ViewModel\Product\PrepaymentDeposit
 */
class PrepaymentDeposit implements \Magento\Framework\View\Element\Block\ArgumentInterface
{
    /**
     * @var \Magento\Framework\Pricing\PriceCurrencyInterface
     */
    private $priceCurrency;
    /**
     * @var \Magento\Framework\Pricing\Helper\Data|Data
     */
    private $helper;

    /**
     * @param PriceCurrencyInterface $priceCurrency
     * @param Data $helper
     */
    public function __construct(
        \Magento\Framework\Pricing\PriceCurrencyInterface $priceCurrency,
        \Magento\Framework\Pricing\Helper\Data $helper
    ) {
        $this->priceCurrency = $priceCurrency;
        $this->helper = $helper;
    }

    /**
     * @param \Magento\Catalog\Model\Product $product
     * @return void
     */
    public function getDepositAmount($product)
    {
        $deposit = 0;
        $price = $product->getFinalPrice();
        switch ($product->getData('deposit_type')) {
            case Data::DEPOSIT_TYPE_FIXED:
                $deposit = $product->getData('deposit_amount');
                $deposit = $deposit < $price ? $deposit : 0;
                break;

            case Data::DEPOSIT_TYPE_PERCENT:
                $depositPercentValue = (float)$product->getData('deposit_amount');
                $deposit = $depositPercentValue * $price / 100;
                $deposit = $deposit < $price ? $deposit : 0;
                break;
        }

        return $deposit;
    }

    /**
     * @param  $value
     * @return string
     */
    public function formatPrice($value)
    {
        return $this->helper->currency($value);
        return $this->priceCurrency->format($value);
    }
}
