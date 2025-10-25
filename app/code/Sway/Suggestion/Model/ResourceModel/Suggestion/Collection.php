<?php


namespace Sway\Suggestion\Model\ResourceModel\Suggestion;


use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'id';
    protected $_eventPrefix = 'sway_suggestion_suggestion_collection';
    protected $_eventObject = 'suggestioncollection';

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Sway\Suggestion\Model\Suggestion', 'Sway\Suggestion\Model\ResourceModel\Suggestion');
    }
}
