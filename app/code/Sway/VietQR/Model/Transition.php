<?php

namespace Sway\VietQR\Model;

use Magento\Framework\Model\AbstractModel;
use Sway\VietQR\Model\ResourceModel\Transition as ResourceModel;
class Transition extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(ResourceModel::class);
    }
}
