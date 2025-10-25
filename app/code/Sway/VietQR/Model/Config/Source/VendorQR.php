<?php

namespace Sway\VietQR\Model\Config\Source;

use Magento\Framework\Option\ArrayInterface;
class VendorQR implements ArrayInterface
{
    /**
     * Return array of options as value-label pairs
     *
     * @return array
     */
    public function toOptionArray()
    {
        return [
            ['value' => 'sepay', 'label' => __('Sepay')],
            ['value' => 'vietQR', 'label' => __('VietQR')],
        ];
    }
}
