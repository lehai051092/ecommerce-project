<?php

namespace Sway\AdvancedReview\Model\ResourceModel;

class Vote extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    public const TABLE_NAME = 'Sway_advanced_review_vote';

    /**
     * Model Initialization
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(self::TABLE_NAME, 'vote_id');
    }
}
