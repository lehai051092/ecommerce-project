<?php

namespace Sway\VietQR\Model\ResourceModel\Order\Grid;

use Magento\Framework\Api\Search\SearchResultInterface;
use Magento\Sales\Model\ResourceModel\Order\Grid\Collection as OriginalCollection;

class Collection extends OriginalCollection implements SearchResultInterface
{
    protected function _renderFiltersBefore()
    {
        $this->getSelect()->joinLeft(
            ['vtd' => $this->getTable('vietqr_transition_details')],
            'main_table.entity_id = vtd.order_id',
            ['vietqr_transition']
        );
        parent::_renderFiltersBefore();
    }
}
