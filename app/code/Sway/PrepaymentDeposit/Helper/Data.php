<?php
declare(strict_types=1);

namespace Sway\PrepaymentDeposit\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;

/**
 * Class Sway\PrepaymentDeposit\Helper\Data
 */
class Data extends AbstractHelper
{
    const XPATH_ENABLE = 'prepayment_deposit/general/enable';

    const XPATH_DEPOSIT_BASE_ON_QTY = 'prepayment_deposit/general/enable';

    const XPATH_DEPOSIT_ALLOW_PAYMENT_METHOD = 'prepayment_deposit/general/payment_methods';

    const DEPOSIT_NOT_ALLOWED = 0;

    const DEPOSIT_TYPE_FIXED = 1;

    const DEPOSIT_TYPE_PERCENT = 2;

    const USE_PREPAYMENT_DEPOSIT  = 'use_prepayment_deposit';

    const TOTAL_DEPOSIT_AMOUNT  = 'total_deposit_amount';

    /**
     * @param Context $context
     */
    public function __construct(
        Context $context
    ) {
        parent::__construct($context);
    }

    /**
     * @param  string $path
     * @return mixed
     */
    protected function getConfig($path)
    {
        return $this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE);
    }

    /**
     * @return bool
     */
    public function isEnabled()
    {
        return (bool) $this->getConfig(self::XPATH_ENABLE);
    }

    /**
     * @return bool
     */
    public function isDepositBaseOnQty()
    {
        return (bool) $this->getConfig(self::XPATH_DEPOSIT_BASE_ON_QTY);
    }

    /**
     * @param  \Magento\Sales\Model\Order $order
     * @return bool
     */
    public function isUserPrepaymentDeposit($order)
    {
        return $order->getData(self::USE_PREPAYMENT_DEPOSIT) && $order->getData(self::TOTAL_DEPOSIT_AMOUNT);
    }

    /**
     * @param  \Magento\Sales\Model\Order $order
     * @return int
     */
    public function getOrderDepositAmount($order)
    {
        return $this->isUserPrepaymentDeposit($order) ? $order->getData(self::TOTAL_DEPOSIT_AMOUNT) : 0;
    }

    /**
     * @return array
     */
    public function getAllowPaymentMethods()
    {
        $config = $this->getConfig(self::XPATH_DEPOSIT_ALLOW_PAYMENT_METHOD);

        return $config ? explode(',', $config) : [];
    }
}
