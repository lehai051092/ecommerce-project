<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Config\Source;

use Magento\Framework\Option\ArrayInterface;

class BillNote implements ArrayInterface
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
                'value' => 1,
                'label' => __('Cho xem hàng, không cho thử.')
            ],
            [
                'value' => 2,
                'label' => __('Cho thử hàng.')
            ],
            [
                'value' => 3,
                'label' => __('Không cho xem hàng.')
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
            1 => __('Cho xem hàng, không cho thử.'),
            2 => __('Cho thử hàng.'),
            3 => __('Không cho xem hàng.'),
        ];
    }
}
