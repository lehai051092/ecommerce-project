<?php

namespace Sway\Product\Model\Config\Source;

use \Magento\Directory\Model\Config\Source\WeightUnit as SourceWeightUnit;

class WeightUnit extends SourceWeightUnit
{
    /**
     * {@inheritdoc}
     */
    public function toOptionArray()
    {
        return [
            ['value' => 'lbs', 'label' => __('lbs')],
            ['value' => 'kgs', 'label' => __('kgs')],
            ['value' => 'grs', 'label' => __('grams')],
        ];
    }
}
