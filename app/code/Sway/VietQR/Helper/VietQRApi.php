<?php
declare(strict_types=1);

namespace Sway\VietQR\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class VietQRApi extends AbstractHelper
{
    /**
     * @param $key
     * @param null $storeId
     * @return mixed
     */
    protected function getConfigVietQRApi($key, $storeId = null)
    {
        $key = 'payment/vietqr_generate_qr_code/' . $key;
        return $this->scopeConfig->getValue($key, ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getApiUrl()
    {
        return $this->getConfigVietQRApi('api_url');
    }

    public function getXClientId()
    {
        return $this->getConfigVietQRApi('x_client_id');
    }

    public function getXApiKey()
    {
        return $this->getConfigVietQRApi('x_api_key');
    }

    public function getAccountNo()
    {
        return $this->getConfigVietQRApi('account_no');
    }

    public function getAccountName()
    {
        return $this->getConfigVietQRApi('account_name');
    }

    public function getAcqId()
    {
        return $this->getConfigVietQRApi('acq_id');
    }

    public function getFormat()
    {
        return $this->getConfigVietQRApi('format');
    }

    public function getTemplate()
    {
        return $this->getConfigVietQRApi('template');
    }
}
