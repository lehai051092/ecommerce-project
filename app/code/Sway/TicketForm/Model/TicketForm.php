<?php


namespace Sway\TicketForm\Model;


use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\AbstractModel;

class TicketForm extends AbstractModel implements IdentityInterface
{
    const OPEN_STATUS = 1;
    const PROCESSING_STATUS = 2;

    const STATUS_LABEL = [
        1 => "Đã Gửi",
        2 => "Đã Phản Hồi"

    ];

    const CACHE_TAG = 'Sway_ticketform_ticketform';

    protected $_cacheTag = 'Sway_ticketform_ticketform';

    protected $_eventPrefix = 'Sway_ticketform_ticketform';

    protected function _construct()
    {
        $this->_init('Sway\TicketForm\Model\ResourceModel\TicketForm');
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
