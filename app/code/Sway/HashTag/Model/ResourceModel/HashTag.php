<?php

namespace Sway\HashTag\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class HashTag extends AbstractDb
{
    public function __construct(\Magento\Framework\Model\ResourceModel\Db\Context $context)
    {
        parent::__construct($context);
    }

    protected function _construct()
    {
        $this->_init('sway_hashtags', 'id');
    }
}
