<?php

namespace Sway\AdvancedReview\Model\Sources;

class Template implements \Magento\Framework\Option\ArrayInterface
{
    public const DEFAULT_TEMPLATE = 'Sway_AdvancedReview::widget/review/content/main.phtml';
    public const LIST_DEFAULT = 'Sway_AdvancedReview::widget/review/sidebar/sidebar.phtml';

    /**
     * @return array
     */
    public function toOptionArray()
    {
        $options = [
            [
                'value' => self::DEFAULT_TEMPLATE,
                'label' => __('Review Grid Template')
            ],
            [
                'value' => self::LIST_DEFAULT,
                'label' => __('Products Images and Names Template (vert.)')
            ]
        ];

        return $options;
    }
}
