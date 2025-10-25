<?php

namespace Sway\AdvancedReview\Model\ResourceModel\Unsubscribe;

use Sway\AdvancedReview\Model\Unsubscribe;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    public function _construct()
    {
        $this->_init(
            Unsubscribe::class,
            \Sway\AdvancedReview\Model\ResourceModel\Unsubscribe::class
        );
    }
}
