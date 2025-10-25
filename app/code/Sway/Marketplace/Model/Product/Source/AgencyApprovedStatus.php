<?php

namespace Sway\Marketplace\Model\Product\Source;

use Magento\Framework\Data\OptionSourceInterface;

class AgencyApprovedStatus implements OptionSourceInterface
{
    /**
     * Get options
     *
     * @return array
     */
    public function toOptionArray()
    {
        $agencyStatusOptions = [
            0 => __('Chờ xử lý'),
            1 => __('Đại lý đã duyệt'),
            2 => __('Đại lý hủy duyệt'),
            3 => __('Đại lý đã từ chối'),
            4 => __('Admin đã duyệt'),
            5 => __('Admin hủy duyệt'),
            6 => __('Admin đã từ chối'),
        ];
        $options = [];
        foreach ($agencyStatusOptions as $key => $value) {
            $options[] = [
                'label' => $value,
                'value' => $key,
            ];
        }
        return $options;
    }
}
