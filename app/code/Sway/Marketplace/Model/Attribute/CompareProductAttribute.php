<?php
declare(strict_types=1);

namespace Sway\Marketplace\Model\Attribute;

/**
 * Class Sway\Marketplace\Model\CompareProductAttribute
 */
class CompareProductAttribute
{
    /**
     * @var array
     */
    protected $attributeProcessors;

    /**
     * @param array $attributeProcessors
     */
    public function __construct(
        array $attributeProcessors = []
    ) {
        $this->attributeProcessors = $attributeProcessors;
    }

    /**
     * Return true if the product has changed at least 1 attribute.
     *
     * @param  \Magento\Catalog\Model\Product $oldProductObj
     * @param  \Magento\Catalog\Model\Product $newProductObject
     * @return bool
     */
    public function compare($oldProductObj, $newProductObject)
    {
        /**
         * @var $processor \Sway\Marketplace\Model\Attribute\Compare\Simple
         */
        foreach ($this->attributeProcessors as $attributeCode => $processor) {
            $result = $processor->compare($attributeCode, $oldProductObj, $newProductObject);
            if ($result) {
                return true;
            }
        }

        return false;
    }
}
