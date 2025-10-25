<?php
declare(strict_types=1);

namespace Sway\Marketplace\Model\Attribute\Compare;

class QuantityAndStockStatus
{
    public function compare($attributeCode, $object1, $object2)
    {
        $value1 = $object1->getData($attributeCode) ?: [];
        $qty1 = (int) $value1['qty'] ?? 0;
        $isInStock1 = (bool) $value1['is_in_stock'] ?? false;

        $value2 = $object2->getData($attributeCode) ?: [];
        $qty2 = (int) $value2['qty'] ?? 0;
        $isInStock2 = (bool) $value2['is_in_stock'] ?? false;

        return !($qty1 == $qty2 && $isInStock1 == $isInStock2);
    }
}
