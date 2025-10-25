<?php
declare(strict_types=1);

namespace Sway\Marketplace\Model\Attribute\Compare;

class TypeArray
{
    public function compare($attributeCode, $object1, $object2)
    {
        $value1 = $object1->getData($attributeCode) ?: [];
        $value2 = $object2->getData($attributeCode) ?: [];

        return count(array_diff($value1, $value2));
    }
}
