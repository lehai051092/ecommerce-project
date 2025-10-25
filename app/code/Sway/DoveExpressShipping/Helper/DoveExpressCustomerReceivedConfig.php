<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class DoveExpressCustomerReceivedConfig extends AbstractHelper
{
    /**
     * @param $key
     * @param null $storeId
     * @return mixed
     */
    protected function getConfig($key, $storeId = null)
    {
        $key = 'carriers/dove_express_customer_received/' . $key;
        return $this->scopeConfig->getValue($key, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * @return mixed
     */
    public function isActive()
    {
        return $this->getConfig('active');
    }

    /**
     * @return string
     */
    public function getExprirePeriod()
    {
        return '+' . $this->getConfig('expire_period') . 'days';
    }
}
