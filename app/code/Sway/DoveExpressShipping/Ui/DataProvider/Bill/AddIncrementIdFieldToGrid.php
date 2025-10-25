<?php

namespace Sway\DoveExpressShipping\Ui\DataProvider\Bill;

use Magento\Framework\Data\Collection;
use Magento\Ui\DataProvider\AddFilterToCollectionInterface;

class AddIncrementIdFieldToGrid implements AddFilterToCollectionInterface
{

    public function addFilter(Collection $collection, $field, $condition = null)
    {
        if (isset($condition['like'])) {
            $collection->addFieldToFilter("increment_id",$condition);
        }
    }
}
