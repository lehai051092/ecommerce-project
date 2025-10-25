<?php
declare(strict_types=1);

namespace Sway\VietnamLocation\Model\Product\Attribute\Backend;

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
        if ($object->getData('sway_vietnam_location') && getType($object->getData('sway_vietnam_location')) == "string" ) {
            $locationData = explode(",", $object->getData('sway_vietnam_location') ?? '');
            $object->setData($this->getAttribute()->getAttributeCode(), $locationData);
        }
        return parent::afterLoad($object);
    }
}
