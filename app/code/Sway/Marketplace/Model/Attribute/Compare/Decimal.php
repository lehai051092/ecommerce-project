<?php
declare(strict_types=1);

namespace Sway\Marketplace\Model\Attribute\Compare;

class Decimal extends \Sway\Marketplace\Model\Attribute\Compare\Simple
{
    /**
     * @param  $attributeCode
     * @param  $object1
     * @param  $object2
     * @return bool
     */
    public function compare($attributeCode, $object1, $object2)
    {
        return (float) $object1->getData($attributeCode) != (float) $object2->getData($attributeCode);
    }
}
