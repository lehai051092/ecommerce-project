<?php

namespace Sway\DoveExpressShipping\Ui\DataProvider\Bill;

use Magento\Framework\Data\Collection;
use Magento\Ui\DataProvider\AddFieldToCollectionInterface;

class AddIncrementIdFieldToCollection implements AddFieldToCollectionInterface
{

    public function addField(Collection $collection, $field, $alias = null)
    {
        $collection->joinField(
            'increment_id',
            'sales_order',
            'increment_id',
            'entity_id=order_id',
            null,
            'left'
        );
    }
}
