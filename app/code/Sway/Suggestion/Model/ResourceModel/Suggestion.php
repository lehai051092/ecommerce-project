<?php


namespace Sway\Suggestion\Model\ResourceModel;


use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Suggestion extends AbstractDb
{
    public function __construct(
        \Magento\Framework\Model\ResourceModel\Db\Context $context
    )
    {
        parent::__construct($context);
    }

    protected function _construct()
    {
        $this->_init('sway_suggestions', 'id');
    }
}
