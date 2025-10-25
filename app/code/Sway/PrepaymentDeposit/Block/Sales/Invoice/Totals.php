<?php
declare(strict_types=1);

namespace Sway\PrepaymentDeposit\Block\Sales\Invoice;

use Magento\Framework\View\Element\Template;

/**
 * Class Sway\PrepaymentDeposit\Block\Sales\Invoice\Totals
 */
class Totals extends \Magento\Framework\View\Element\Template
{
    /**
     * @var \Sway\PrepaymentDeposit\Helper\Data
     */
    protected $helper;

    /**
     * @param \Sway\PrepaymentDeposit\Helper\Data $helper
     * @param Template\Context $context
     * @param array $data
     */
    public function __construct(
        \Sway\PrepaymentDeposit\Helper\Data $helper,
        Template\Context $context,
        array $data = []
    ) {
        $this->helper = $helper;
        parent::__construct($context, $data);
    }

    /**
     * Get totals source object
     *
     * @return \Magento\Sales\Model\Order
     */
    public function getSource()
    {
        return $this->getParentBlock()->getSource();
    }

    /**
     * @return $this
     */
    public function initTotals()
    {
        /** @var \Magento\Sales\Model\Order\Invoice $invoice */
        $invoice = $this->getSource();
        $order = $invoice->getOrder();
        if ($this->helper->isUserPrepaymentDeposit($order)) {
            $depositAmount = $this->helper->getOrderDepositAmount($order);
            $total = new \Magento\Framework\DataObject(
                [
                    'code' => $this->getNameInLayout(),
                    'label' => __('Cọc trước'),
                    'value' => $depositAmount,
                    'base_value' => $depositAmount,
                ]
            );
            $this->getParentBlock()->addTotalBefore($total, 'grand_total');

            // Add our total information to the set of other totals
            $total = new \Magento\Framework\DataObject(
                [
                    'code' => 'amount_pay_late',
                    'label' => __('Còn lại'),
                    'value' => $order->getGrandTotal() - $depositAmount,
                    'base_value' => $order->getGrandTotal() - $depositAmount,
                ]
            );
            $this->getParentBlock()->addTotalBefore($total, 'grand_total');
        }
        return $this;
    }
}
