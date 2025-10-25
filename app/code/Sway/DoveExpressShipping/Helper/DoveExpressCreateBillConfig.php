<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class DoveExpressCreateBillConfig extends AbstractHelper
{
    /**
     * @param $key
     * @param null $storeId
     * @return mixed
     */
    protected function getConfig($key, $storeId = null)
    {
        $key = 'carriers/dove_express_create_bill/' . $key;
        return $this->scopeConfig->getValue($key, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * @param
     * @return mixed
     */
    public function isActive()
    {
        return $this->getConfig('active');
    }

    /**
     * @param
     * @return mixed
     */
    public function getApiEndpoint()
    {
        return $this->getConfig('api_endpoint');
    }

    /**
     * @param
     * @return mixed
     */
    public function getNumberOfExecutableObjects()
    {
        return $this->getConfig('number_of_executable_objects');
    }

    /**
     * @param
     * @return mixed
     */
    public function getMaxRetryTimes()
    {
        return $this->getConfig('max_retry_times');
    }

    /**
     * @param
     * @return mixed
     */
    public function getCBillCheck()
    {
        return $this->getConfig('c_bill_check');
    }

    /**
     * @param
     * @return mixed
     */
    public function getCBillNote()
    {
        return $this->getConfig('c_ghi_chu_bat_buoc');
    }

    /**
     * @param
     * @return mixed
     */
    public function getCBillContent()
    {
        return $this->getConfig('c_noi_dung');
    }

    /**
     * @param
     * @return mixed
     */
    public function getCBillPayment()
    {
        return $this->getConfig('c_hinh_thuc_thanh_toan');
    }
}
