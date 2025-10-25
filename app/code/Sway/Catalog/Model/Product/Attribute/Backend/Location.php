<?php
declare(strict_types=1);

namespace Sway\Catalog\Model\Product\Attribute\Backend;

use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\Backend\AbstractBackend;

class Location extends AbstractBackend
{
    /**
     * Set sway location to product data
     *
     * @param Product $object
     * @return $this
     */
    public function afterLoad($object)
    {
        $locationData = !is_array($object->getSwayLocation()) ? explode(",", $object->getSwayLocation() ?? '') : $object->getSwayLocation();
        $object->setData($this->getAttribute()->getAttributeCode(), $locationData);
        return parent::afterLoad($object);
    }
}
