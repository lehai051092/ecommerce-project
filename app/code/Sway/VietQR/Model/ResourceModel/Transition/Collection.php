<?php

namespace Sway\VietQR\Model\ResourceModel\Transition;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Sway\VietQR\Model\Transition as Model;
use Sway\VietQR\Model\ResourceModel\Transition as ResourceModel;

class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(Model::class, ResourceModel::class);
    }
}
