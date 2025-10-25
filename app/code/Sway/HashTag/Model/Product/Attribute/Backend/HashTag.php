<?php
declare(strict_types=1);

namespace Sway\HashTag\Model\Product\Attribute\Backend;

use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\Backend\AbstractBackend;

class HashTag extends AbstractBackend
{
    /**
     * Set sway location to product data
     *
     * @param Product $object
     * @return $this
     */
    public function afterLoad($object)
    {
        if ($object->getData('sway_hashtag')) {
            $object->setData($this->getAttribute()->getAttributeCode(), $object->getData('sway_hashtag'));
        }
        return parent::afterLoad($object);
    }
}
