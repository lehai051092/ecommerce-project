<?php
namespace Sway\OrderPrint\Block\Order;

use Magento\Framework\View\Element\Template\Context;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Model\Order\Address;
use Magento\Sales\Model\Order\Address\Renderer as AddressRenderer;
use Webkul\Marketplace\Helper\Data as HelperData;

class OrderPrint extends \Magento\Framework\View\Element\Template
{
    protected $orderRepository;

    protected $addressRenderer;

    protected $helperData;

    private $order;

    public function __construct(
        OrderRepositoryInterface $orderRepository,
        AddressRenderer $addressRenderer,
        HelperData $helperData,
        Context $context,
        array $data = []
    ) {
        $this->orderRepository = $orderRepository;
        $this->addressRenderer = $addressRenderer;
        $this->helperData = $helperData;
        parent::__construct($context, $data);
    }

    public function getOrder()
    {
        if (!$this->order) {
            $orderId = $this->getRequest()->getParam('order_id');
            $order = $this->orderRepository->get($orderId);
            $this->order = $order;
        }

        return $this->order;
    }

    public function getCustomerName(Address $address)
    {
        return $address->getData('firstname') . ' ' . $address->getData('lastname');
    }

    public function getAddress(Address $address)
    {
        return $this->addressRenderer->format($address, 'html');
    }

    public function getShopInfor()
    {
        $sellerInfor = $this->helperData->getSellerInfo($this->helperData->getCustomerId());

        return $sellerInfor;
    }

    public function getRemainTotal()
    {
        $order = $this->getOrder();
        if ($order->getPayment()->getMethod() == 'checkmo') {
            return $order->formatPrice($order->getGrandTotal());
        }

        $amountPayLate = 0;
        if ($order->getData(\Sway\PrepaymentDeposit\Helper\Data::USE_PREPAYMENT_DEPOSIT)
            && $order->getData(\Sway\PrepaymentDeposit\Helper\Data::TOTAL_DEPOSIT_AMOUNT)
        ) {
            $depositAmount = $order->getData(\Sway\PrepaymentDeposit\Helper\Data::TOTAL_DEPOSIT_AMOUNT);
            $amountPayLate = $order->getGrandTotal() - $depositAmount;
        }


        return $order->formatPrice($amountPayLate);
    }
}
