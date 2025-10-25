<?php
declare(strict_types=1);

namespace Sway\Marketplace\Model\Product\Source;

use Webkul\Marketplace\Model\Product\Source\OrderListStatus as SourceOrderListStatus;

class OrderListStatus extends SourceOrderListStatus
{
    /**
     * Get options
     *
     * @return array
     */
    public function toOptionArray()
    {
        $availableOptions = parent::toOptionArray();
        $options = [];
        foreach ($availableOptions as $key => $value) {
            $options[] = [
                'label' =>  $value['label'],
                'row_label' =>  "<span class='wk-mp-grid-status wk-mp-grid-status-".
                $value['value']."'>".__($value['label'])."</span>",
                'value' => $value['value'],
            ];
        }
        return $options;
    }
}
