<?php

namespace Sway\AdvancedReview\Model\ResourceModel\Comment;

use Sway\AdvancedReview\Api\Data\CommentInterface;
use Sway\AdvancedReview\Model\Comment;
use Sway\AdvancedReview\Model\ResourceModel\Comment as CommentResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    public function _construct()
    {
        $this->_init(Comment::class, CommentResource::class);
        $this->_setIdFieldName(CommentInterface::ID);
    }
}
