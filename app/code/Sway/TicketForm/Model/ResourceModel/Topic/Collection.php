<?php


namespace Sway\TicketForm\Model\ResourceModel\Topic;


use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'topic_id';
    protected $_eventPrefix = 'Sway_topic_topic_collection';
    protected $_eventObject = 'topic_collection';

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Sway\TicketForm\Model\Topic', 'Sway\TicketForm\Model\ResourceModel\Topic');
    }
}
