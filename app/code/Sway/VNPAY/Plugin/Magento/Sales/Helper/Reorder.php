<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\VNPAY\Plugin\Magento\Sales\Helper;

use Magento\Sales\Api\OrderRepositoryInterface;
use Sway\VNPAY\Helper\Data;
use Sway\VNPAY\Model\VNPAY;

/**
 * Class Sway\VNPAY\Plugin\Magento\Sales\Helper\Reorder
 */
class Reorder
{
    /**
     * @var \Magento\Sales\Api\OrderRepositoryInterface
     */
    protected $orderRepository;

    /**
     * @var \Sway\VNPAY\Helper\Data
     */
    protected $vnpayHelper;

    /**
     * @param Data $vnpayHelper
     * @param OrderRepositoryInterface $orderRepository
     */
    public function __construct(
        \Sway\VNPAY\Helper\Data $vnpayHelper,
        \Magento\Sales\Api\OrderRepositoryInterface $orderRepository
    ) {
        $this->vnpayHelper = $vnpayHelper;
        $this->orderRepository = $orderRepository;
    }

    /**
     * @param \Magento\Sales\Helper\Reorder $subject
     * @param $result
     * @param $orderId
     * @return mixed
     */
    public function afterCanReorder(
        \Magento\Sales\Helper\Reorder $subject,
        $result,
        $orderId
    ) {
        if (!$result) {
            return $result;
        }

        $order = $this->orderRepository->get($orderId);
        if ($order->getPayment() && $order->getPayment()->getMethod() == VNPAY::PAYMENT_METHOD_VNPAY_CODE) {
            if ($this->vnpayHelper->canRepayment($order)) {
                return false;
            }
        }

        return $result;
    }
}
