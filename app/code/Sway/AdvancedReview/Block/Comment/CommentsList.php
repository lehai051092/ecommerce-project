<?php

namespace Sway\AdvancedReview\Block\Comment;

use Sway\AdvancedReview\Api\Data\CommentInterface;
use Magento\Framework\View\Element\Template;

class CommentsList extends Template
{
    /**
     * @var string
     */
    protected $_template = 'Sway_AdvancedReview::comments/list.phtml';

    public function __construct(
        Template\Context $context,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * @return CommentInterface[]
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getComments()
    {
        return $this->getParentBlock()->getComments();
    }
}
