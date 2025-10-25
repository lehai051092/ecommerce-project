<?php
declare(strict_types=1);

namespace Sway\Catalog\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class Catalog extends AbstractHelper
{
    protected const CONFIG_ACTIVE_HOTKEYS = 'sway_catalog/product/active';
    protected const CONFIG_SET_PERIOD_PRODUCT_LIST_BEST_SELLERS = 'sway_catalog/product/set_period_product_list_best_sellers';
    protected const CONFIG_SET_PERIOD_HOTKEYS_BEST_SELLERS = 'sway_catalog/product/set_period_hotkeys_best_sellers';
    protected const CONFIG_SET_HOTKEYS_COUNT = 'sway_catalog/product/set_hotkeys_count';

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
    public function isActiveHotkeys()
    {
        return $this->getConfigValue(self::CONFIG_ACTIVE_HOTKEYS);
    }

    /**
     * @return string
     */
    public function getPeriodProductListBestSellers()
    {
        return $this->getConfigValue(self::CONFIG_SET_PERIOD_PRODUCT_LIST_BEST_SELLERS);
    }

    /**
     * @return string
     */
    public function getPeriodHotkeysBestSellers()
    {
        return $this->getConfigValue(self::CONFIG_SET_PERIOD_HOTKEYS_BEST_SELLERS);
    }

    /**
     * @return int
     */
    public function getHotkeysCount()
    {
        return (int)$this->getConfigValue(self::CONFIG_SET_HOTKEYS_COUNT);
    }
}
