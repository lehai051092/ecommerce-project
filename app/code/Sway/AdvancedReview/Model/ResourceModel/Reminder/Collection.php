<?php

namespace Sway\AdvancedReview\Model\ResourceModel\Reminder;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    public function _construct()
    {
        $this->_init(
            \Sway\AdvancedReview\Model\Reminder::class,
            \Sway\AdvancedReview\Model\ResourceModel\Reminder::class
        );
        $this->_idFieldName = 'entity_id';
    }
}
