<?php
declare(strict_types=1);

namespace Sway\Marketplace\Model\Attribute\Compare;

class TextArea
{
    public function compare($attributeCode, $object1, $object2)
    {
        return trim($object1->getData($attributeCode) ?: '') != trim($object2->getData($attributeCode) ?: '');
    }
}
