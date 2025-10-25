<?php

namespace Sway\Suggestion\Model;

use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\AbstractModel;

class Suggestion extends AbstractModel implements IdentityInterface
{
    const CACHE_TAG = 'sway_suggestion_suggestion';

    protected $_cacheTag = 'sway_suggestion_suggestion';

    protected $_eventPrefix = 'sway_suggestion_suggestion';

    protected function _construct()
    {
        $this->_init('Sway\Suggestion\Model\ResourceModel\Suggestion');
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
