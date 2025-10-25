<?php
declare(strict_types=1);

namespace Sway\Marketplace\Model\Attribute\Compare;

class SwayAllowShippingMethods
{
    public function compare($attributeCode, $object1, $object2)
    {
        $value1 = $object1->getData($attributeCode) ?: [];
        if (!is_array($value1)) {
            $value1 = explode(',', $value1);
        }
        $value2 = $object2->getData($attributeCode) ?: [];
        if (!is_array($value2)) {
            $value2 = explode(',', $value2);
        }
        return count(array_diff($value1, $value2));
    }
}
