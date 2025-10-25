<?php
declare(strict_types=1);

namespace Sway\Theme\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class ContactButtons extends AbstractHelper
{
    protected const CONFIG_CONTACT_BUTTONS_CALL_TO = 'sway_theme/contact_buttons/call_to';
    protected const CONFIG_CONTACT_BUTTONS_MESSENGER_REDIRECT_TO = 'sway_theme/contact_buttons/messenger_redirect_to';
    protected const CONFIG_CONTACT_BUTTONS_ZALO_REDIRECT_TO = 'sway_theme/contact_buttons/zalo_redirect_to';

    /**
     * @param $field
     * @param int $storeId
     * @return mixed
     */
    public function getConfigValue($field, int $storeId = 0)
    {
        return $this->scopeConfig->getValue($field, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * @return string
     */
    public function getCallTo()
    {
        return $this->getConfigValue(self::CONFIG_CONTACT_BUTTONS_CALL_TO);
    }

    /**
     * @return string
     */
    public function getMessengerRedirectTo()
    {
        return $this->getConfigValue(self::CONFIG_CONTACT_BUTTONS_MESSENGER_REDIRECT_TO);
    }

    /**
     * @return string
     */
    public function getZaloRedirectTo()
    {
        return $this->getConfigValue(self::CONFIG_CONTACT_BUTTONS_ZALO_REDIRECT_TO);
    }
}
