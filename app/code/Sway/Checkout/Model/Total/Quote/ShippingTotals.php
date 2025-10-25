<?php
declare(strict_types=1);

namespace Sway\Checkout\Model\Total\Quote;

class ShippingTotals extends \Magento\Quote\Model\Quote\Address\Total\AbstractTotal
{
    /**
     * @var \Sway\SplitOrder\Api\QuoteHandlerInterface
     */
    protected $quoteHandler;

    /**
     * @param \Sway\SplitOrder\Api\QuoteHandlerInterface $quoteHandler
     */
    public function __construct(
        \Sway\SplitOrder\Api\QuoteHandlerInterface $quoteHandler
    ) {
        $this->quoteHandler = $quoteHandler;
    }

    /**
     * @param \Magento\Quote\Model\Quote $quote
     * @param \Magento\Quote\Api\Data\ShippingAssignmentInterface $shippingAssignment
     * @param \Magento\Quote\Model\Quote\Address\Total $total
     * @return $this|bool
     */
    public function collect(
        \Magento\Quote\Model\Quote $quote,
        \Magento\Quote\Api\Data\ShippingAssignmentInterface $shippingAssignment,
        \Magento\Quote\Model\Quote\Address\Total $total
    ) {
        parent::collect($quote, $shippingAssignment, $total);

        $quotes = $this->quoteHandler->normalizeQuotes($quote) ?: [];

        $totalShippingAmount = 0;
        $totalShippingFee = 0;
        foreach ($quotes as $items) {
            if (isset($items[0])) {
                /** @var \Magento\Quote\model\Quote\Item $quoteItem */
                $quoteItem = $items[0];
                $totalShippingAmount += $quoteItem->getShippingAmount();
                $totalShippingFee += $quoteItem->getShippingFee();
            }
        }

        $totalShippingAmount += $totalShippingFee;
        $total->setTotalAmount('shipping', $totalShippingAmount);
        $total->setBaseTotalAmount('shipping', $totalShippingAmount);
        $total->setBaseShippingAmount($totalShippingAmount);
        $total->setShippingAmount($totalShippingAmount);

        return $this;
    }
}
