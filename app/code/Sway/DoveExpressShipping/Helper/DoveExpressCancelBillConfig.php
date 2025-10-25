<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class DoveExpressCancelBillConfig extends AbstractHelper
{
    /**
     * @param $key
     * @param null $storeId
     * @return mixed
     */
    protected function getConfig($key, $storeId = null)
    {
        $key = 'carriers/dove_express_cancel_bill/' . $key;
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
     * @return mixed
     */
    public function getApiEndpoint()
    {
        return $this->getConfig('api_endpoint');
    }
}
