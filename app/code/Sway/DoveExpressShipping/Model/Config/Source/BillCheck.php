<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Config\Source;

use Magento\Framework\Option\ArrayInterface;

class BillCheck implements ArrayInterface
{
    /**
     * Options getter
     *
     * @return array
     */
    public function toOptionArray()
    {
        return [
            [
                'value' => 0,
                'label' => __('DOVE')
            ],
            [
                'value' => 1,
                'label' => __('SWAY')
            ],
        ];
    }

    /**
     * Get options in "key-value" format
     *
     * @return array
     */
    public function toArray()
    {
        return [
            0 => __('DOVE'),
            1 => __('SWAY'),
        ];
    }
}
