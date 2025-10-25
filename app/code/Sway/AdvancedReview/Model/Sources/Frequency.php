<?php

namespace Sway\AdvancedReview\Model\Sources;

use Magento\Framework\Option\ArrayInterface;

class Frequency implements ArrayInterface
{
    public const PER_PRODUCT = 0;
    public const PER_CUSTOMER = 1;
    public const PER_ORDER = 2;

    /**
     * @return array
     */
    public function toOptionArray()
    {
        $options = [
            [
                'value' => self::PER_PRODUCT,
                'label' => __('Once per product')
            ],
            [
                'value' => self::PER_CUSTOMER,
                'label' => __('Once per customer')
            ],
            [
                'value' => self::PER_ORDER,
                'label' => __('Once per order')
            ]
        ];

        return $options;
    }
}
