<?php
declare(strict_types=1);

namespace Sway\PrepaymentDeposit\Block\Adminhtml\Sales\Order;

use Sway\PrepaymentDeposit\Helper\Data;

class Totals extends \Magento\Sales\Block\Adminhtml\Order\Totals
{
    /**
     * @return $this
     */
    protected function initTotals()
    {
        parent::_initTotals();

        $order = $this->getOrder();
        if (!$order->getData(Data::USE_PREPAYMENT_DEPOSIT) || !$order->getData(Data::TOTAL_DEPOSIT_AMOUNT)) {
            return $this;
        }

        $block = $this->getParentBlock();
        $depositAmount = $order->getData('total_deposit_amount');


        $block->addTotal(new \Magento\Framework\DataObject([
            'code'        => 'deposit',
            'value'       => $depositAmount,
            'label'       => __('Cọc trước'),
            'area'        => 'footer',
            'strong'      => $this->getStrong(),
        ]), 'grand_total');

        $block->addTotal(new \Magento\Framework\DataObject([
            'code'        => 'pay_late',
            'value'       => $order->getGrandTotal() - $depositAmount,
            'label'       => __('Còn lại'),
            'area'        => 'footer',
            'strong'      => $this->getStrong(),
        ]), 'deposit');

        return $this;
    }
}
