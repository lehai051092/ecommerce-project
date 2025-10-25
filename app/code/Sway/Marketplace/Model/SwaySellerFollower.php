<?php

namespace Sway\Marketplace\Model;

use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\AbstractModel;

class SwaySellerFollower extends AbstractModel implements IdentityInterface
{
    const CACHE_TAG = 'sway_seller_follower';

    protected $_cacheTag = 'sway_seller_follower';

    protected function _construct()
    {
        $this->_init('Sway\Marketplace\Model\ResourceModel\SwaySellerFollower');
    }

    public function getIdentities()
    {
        return [self::CACHE_TAG . '_' . $this->getId()];
    }

    public function getDefaultValues()
    {
        $values = [];

        return $values;
    }
}
