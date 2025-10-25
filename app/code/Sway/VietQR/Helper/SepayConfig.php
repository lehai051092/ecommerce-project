<?php

namespace Sway\VietQR\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class SepayConfig extends AbstractHelper
{
    /**
     * @param $key
     * @param null $storeId
     * @return mixed
     */
    protected function getConfigSepay($key, $storeId = null)
    {
        $key = 'payment/sepay_generate_qr_code/' . $key;
        return $this->scopeConfig->getValue($key, ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getConfigQrCodeRenderFrom($key = "payment/vietqr/qr_code", $storeId = null) {
        return $this->scopeConfig->getValue($key, ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getShortCodeBank()
    {
        return $this->getConfigSepay('bank_name');
    }

    public function getAccountNumber()
    {
        return $this->getConfigSepay('account_no');
    }

    public function getAccountName()
    {
        return $this->getConfigSepay('account_name');
    }

    public function getTemplate()
    {
        return $this->getConfigSepay('template');
    }
}
