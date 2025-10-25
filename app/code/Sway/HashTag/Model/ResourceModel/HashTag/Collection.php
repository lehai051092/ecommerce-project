<?php


namespace Sway\HashTag\Model\ResourceModel\HashTag;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'id';

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Sway\HashTag\Model\HashTag', 'Sway\HashTag\Model\ResourceModel\HashTag');
    }
}
