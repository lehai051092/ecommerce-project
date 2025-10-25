<?php

namespace Sway\DoveExpressShipping\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Rates extends AbstractDb
{

    protected function _construct()
    {
        $this->_init('sway_shipping_rates', 'rate_id');
    }

}
