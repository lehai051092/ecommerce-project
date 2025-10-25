<?php


namespace Sway\TicketForm\Model\ResourceModel\TicketForm;


use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'ticket_form_id';
    protected $_eventPrefix = 'Sway_ticketform_ticketform_collection';
    protected $_eventObject = 'ticketform_collection';

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Sway\TicketForm\Model\TicketForm', 'Sway\TicketForm\Model\ResourceModel\TicketForm');
    }
}
