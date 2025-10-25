<?php

namespace Sway\AdvancedReview\Model\Sources;

class Status extends \Magento\Sales\Model\Config\Source\Order\Status
{
    /**
     * @return array
     */
    public function toOptionArray()
    {
        $options = parent::toOptionArray();
        $removedStatuses = ['pending', 'fraud', 'canceled', 'holded'];
        foreach ($options as $key => $option) {
            if (isset($option['value']) && in_array($option['value'], $removedStatuses)) {
                unset($options[$key]);
            }
        }

        return $options;
    }
}
