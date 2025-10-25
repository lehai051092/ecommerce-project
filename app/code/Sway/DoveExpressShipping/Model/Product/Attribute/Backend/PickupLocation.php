<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Product\Attribute\Backend;

use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\Backend\AbstractBackend;

class PickupLocation extends AbstractBackend
{
    /**
     * Set sway location to product data
     *
     * @param Product $object
     * @return $this
     */
    public function afterLoad($object)
    {
        $object->setData($this->getAttribute()->getAttributeCode(), $object->getData('sway_dove_express_pickup_store'));
        return parent::afterLoad($object);
    }
}
