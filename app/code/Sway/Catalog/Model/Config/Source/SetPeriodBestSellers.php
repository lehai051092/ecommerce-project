<?php
declare(strict_types=1);

namespace Sway\Catalog\Model\Config\Source;

use Magento\Framework\Option\ArrayInterface;

class SetPeriodBestSellers implements ArrayInterface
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
                'value' => 'day', 'label' => __('Day')
            ],
            [
                'value' => 'month', 'label' => __('Month')
            ],
            [
                'value' => 'year', 'label' => __('Year')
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
            'day' => __('Day'),
            'month' => __('Month'),
            'year' => __('Year')
        ];
    }
}
