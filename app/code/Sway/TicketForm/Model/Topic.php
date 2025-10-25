<?php


namespace Sway\TicketForm\Model;


use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\AbstractModel;

class Topic extends AbstractModel implements IdentityInterface
{
    const CACHE_TAG = 'Sway_topic_topic';

    protected $_cacheTag = 'Sway_topic_topic';

    protected $_eventPrefix = 'Sway_topic_topic';

    protected function _construct()
    {
        $this->_init('Sway\TicketForm\Model\ResourceModel\Topic');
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
