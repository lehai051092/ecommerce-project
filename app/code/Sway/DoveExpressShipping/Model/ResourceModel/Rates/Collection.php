<?php

namespace Sway\DoveExpressShipping\Model\ResourceModel\Rates;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{

    /**
     * @inheritDoc
     */
    protected $_idFieldName = 'rate_id';

    /**
     * @inheritDoc
     */
    protected function _construct()
    {
        $this->_init(
            \Sway\DoveExpressShipping\Model\Rates::class,
            \Sway\DoveExpressShipping\Model\ResourceModel\Rates::class
        );
    }
}
