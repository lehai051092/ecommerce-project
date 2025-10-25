<?php

namespace Sway\HashTag\Model;

use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\AbstractModel;

class HashTag extends AbstractModel implements IdentityInterface
{
    const CACHE_TAG = 'sway_hashtag_hashtag';

    protected $_cacheTag = 'sway_hashtag_hashtag';

    protected $_eventPrefix = 'sway_hashtag_hashtag';

    protected function _construct()
    {
        $this->_init('Sway\HashTag\Model\ResourceModel\HashTag');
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
