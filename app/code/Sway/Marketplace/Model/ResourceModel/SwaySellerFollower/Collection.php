<?php

namespace Sway\Marketplace\Model\ResourceModel\SwaySellerFollower;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
    protected $_idFieldName = 'id';
    protected $_eventPrefix = 'sway_seller_follower_collection';
    protected $_eventObject = 'sway_seller_follower_collection';

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Sway\Marketplace\Model\SwaySellerFollower', 'Sway\Marketplace\Model\ResourceModel\SwaySellerFollower');
    }

}
