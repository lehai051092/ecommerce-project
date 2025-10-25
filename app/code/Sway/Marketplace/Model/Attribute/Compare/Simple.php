<?php
declare(strict_types=1);

namespace Sway\Marketplace\Model\Attribute\Compare;

class Simple
{
    public function compare($attributeCode, $object1, $object2)
    {
        return $object1->getData($attributeCode) != $object2->getData($attributeCode);
    }
}
