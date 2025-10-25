<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Config\Source;

use Magento\Framework\Option\ArrayInterface;

class WorkArea implements ArrayInterface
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
                'label' => __('Lựa Chọn')
            ],
            [
                'value' => 1,
                'label' => __('Hà Nội')
            ],
            [
                'value' => 2,
                'label' => __('Hồ Chí Minh')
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
            0 => __('Lựa Chọn'),
            1 => __('Hà Nội'),
            2 => __('Hồ Chí Minh'),
        ];
    }
}
