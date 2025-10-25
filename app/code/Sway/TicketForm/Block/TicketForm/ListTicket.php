<?php


namespace Sway\TicketForm\Block\TicketForm;


class ListTicket extends \Magento\Framework\View\Element\Template
{
    /**
     * @var \Magento\Customer\Helper\Session\CurrentCustomer
     */
    protected $currentCustomer;

    /**
     * @var \Sway\TicketForm\Model\ResourceModel\TicketForm\CollectionFactory
     */
    protected $ticketFormFactory;

    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Customer\Helper\Session\CurrentCustomer $currentCustomer,
        \Sway\TicketForm\Model\ResourceModel\TicketForm\CollectionFactory $ticketFormFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->currentCustomer = $currentCustomer;
        $this->ticketFormFactory = $ticketFormFactory;
    }

    public function _prepareLayout()
    {
        return parent::_prepareLayout();
    }

    public function getTicketFormCollection()
    {
        return $this->ticketFormFactory->create()->addFieldToFilter('customer_id', $this->currentCustomer->getCustomerId())->getData();
    }
}
