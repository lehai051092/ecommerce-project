<?php

namespace Sway\VietQR\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;
class Transition extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('transition_payment_qr', 'transition_id');
    }
}
