<?php

namespace Sway\Sales\Model\Rewrite\ResourceModel\Report\Order;

class Updatedat extends Createdat
{
    public function aggregate($from = null, $to = null)
    {
        return $this->_aggregateByField('updated_at', $from, $to);
    }
}
