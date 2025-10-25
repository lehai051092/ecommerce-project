<?php
declare(strict_types=1);

namespace Sway\VNPAY\Block\Order\History;

use Magento\Framework\View\Element\Template;

class PaymentButton extends \Magento\Framework\View\Element\Template
{
    /**
     * @var \Sway\VNPAY\Helper\Data
     */
    protected $vnpayHelper;

    /**
     * @param \Sway\VNPAY\Helper\Data $vnpayHelper
     * @param Template\Context $context
     * @param array $data
     */
    public function __construct(
        \Sway\VNPAY\Helper\Data $vnpayHelper,
        Template\Context $context,
        array $data = []
    ) {
        $this->vnpayHelper = $vnpayHelper;
        parent::__construct($context, $data);
    }

    /**
     * @var \Magento\Sales\Api\Data\OrderInterface
     */
    private $order;

    /**
     * Set order
     *
     * @param \Magento\Sales\Api\Data\OrderInterface $order
     * @return $this
     */
    public function setOrder(\Magento\Sales\Api\Data\OrderInterface $order)
    {
        $this->order = $order;
        return $this;
    }

    /**
     * Get order
     *
     * @return \Magento\Sales\Api\Data\OrderInterface
     */
    public function getOrder()
    {
        return $this->order;
    }

    /**
     * @return bool
     */
    public function canRepayment()
    {
        $order = $this->getOrder();
        if (!in_array($order->getStatus(), ['pending', 'processing'])) {
            return false;
        }

        if ($order->getInvoiceCollection()->count()) {
            return false;
        }
        if ($order->getIsPaymentFailure()) {
            return true;
        }
        return strtotime($order->getCreatedAt()) + 10 * 60 < strtotime('now');
    }

    /**
     * @param  \Magento\Sales\Model\Order $order
     * @return string
     */
    public function getRepaymentLink($order)
    {
        return $this->getUrl('paymentvnpay/order/repayment', ['order_id' => $order->getId()]);
    }
}
