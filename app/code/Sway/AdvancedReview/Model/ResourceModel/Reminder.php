<?php

namespace Sway\AdvancedReview\Model\ResourceModel;

class Reminder extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    public const MAIN_TABLE = 'Sway_advanced_review_reminder';

    /**
     * Model Initialization
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_setResource('sales');
        $this->_init(self::MAIN_TABLE, 'entity_id');
    }
}
