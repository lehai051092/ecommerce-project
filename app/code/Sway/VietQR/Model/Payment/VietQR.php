<?php
declare(strict_types=1);

namespace Sway\VietQR\Model\Payment;

use Magento\Payment\Model\Method\AbstractMethod;

class VietQR extends AbstractMethod
{
    const PAYMENT_METHOD_VIET_QR_CODE = 'vietqr';

    protected $_code = self::PAYMENT_METHOD_VIET_QR_CODE;
    protected $_isOffline = true;

    public function isAvailable(
        \Magento\Quote\Api\Data\CartInterface $quote = null
    ) {
        return parent::isAvailable($quote);
    }
}
