<?php
declare(strict_types=1);

namespace Sway\VNPAY\Helper;

use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Model\Order;

/**
 * Class Sway\VNPAY\Helper\Data
 */
class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    /**
     * @param Order|OrderInterface $order
     * @return bool
     */
    public function canRepayment($order)
    {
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
}
