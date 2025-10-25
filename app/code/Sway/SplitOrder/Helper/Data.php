<?php

/**
 * A Magento 2 module named Sway/SplitOrder
 * Copyright (C) 2018 Sway
 *
 * This file included in Sway/SplitOrder is licensed under OSL 3.0
 *
 * http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
 * Please see LICENSE.txt for the full text of the OSL 3.0 license
 */

namespace Sway\SplitOrder\Helper;

use Magento\Store\Model\ScopeInterface;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    /**
     * Check if module is active.
     *
     * @param int $storeId
     * @return bool
     */
    public function isActive($storeId = null)
    {
        return (bool) $this->scopeConfig->isSetFlag(
            'sway_split_order/module/enabled',
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * @param $storeId
     * @return mixed
     */
    public function splitByProductAttribute($storeId = null)
    {
        return $this->scopeConfig->getValue(
            'sway_split_order/options/split_by_product_attribute',
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get attributes to split.
     *
     * @param int $storeId
     * @return array
     */
    public function getAttributes($storeId = null)
    {
        $values = $this->scopeConfig->getValue(
            'sway_split_order/options/attributes',
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        return $values ? explode(',', $values) : [];
    }

    /**
     * @param $storeId
     * @return bool
     */
    public function isSplitByShippingAddress($storeId = null)
    {
        return (bool) $this->scopeConfig->getValue(
            'sway_split_order/options/split_by_shipping_address',
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * @param $storeId
     * @return bool
     */
    public function isSplitByShippingMethod($storeId = null)
    {
        return (bool) $this->scopeConfig->getValue(
            'sway_split_order/options/split_by_shipping_method',
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * @param $storeId
     * @return bool
     */
    public function isSplitByProductLocation($storeId = null)
    {
        return (bool) $this->scopeConfig->getValue(
            'sway_split_order/options/split_by_product_location',
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Check if should split delivery.
     *
     * @param string $storeId
     * @return bool
     */
    public function getShippingSplit($storeId = null)
    {
        return (bool) $this->scopeConfig->isSetFlag(
            'sway_split_order/options/shipping',
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get which kind of attribute related with qty should be load.
     *
     * @param int $storeId
     * @return bool
     */
    public function getQtyType($storeId = null)
    {
        return $this->scopeConfig->getValue(
            'sway_split_order/options/attribute_qty',
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * If should apply out of stock if inventory is empty.
     *
     * @param int $storeId
     * @return string
     */
    public function getBackorder($storeId = null)
    {
        return (bool) $this->scopeConfig->isSetFlag(
            'sway_split_order/options/qty_backorder',
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }
}
