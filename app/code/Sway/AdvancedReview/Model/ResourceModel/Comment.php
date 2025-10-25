<?php

namespace Sway\AdvancedReview\Model\ResourceModel;

use Sway\AdvancedReview\Api\Data\CommentInterface;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Comment extends AbstractDb
{
    /**
     * Model Initialization
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(CommentInterface::TABLE, CommentInterface::ID);
    }
}
