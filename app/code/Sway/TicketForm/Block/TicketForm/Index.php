<?php


namespace Sway\TicketForm\Block\TicketForm;


class Index extends \Magento\Framework\View\Element\Template
{
    /**
     * @var \Magento\Customer\Helper\Session\CurrentCustomer
     */
    protected $currentCustomer;

    /**
     * @var \Sway\TicketForm\Model\ResourceModel\Topic\CollectionFactory
     */
    protected $topicFactory;

    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Customer\Helper\Session\CurrentCustomer $currentCustomer,
        \Sway\TicketForm\Model\ResourceModel\Topic\CollectionFactory $topicFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->currentCustomer = $currentCustomer;
        $this->topicFactory = $topicFactory;
    }

    public function _prepareLayout()
    {
        return parent::_prepareLayout();
    }

    public function getTopicCollection()
    {
        $topics = $this->topicFactory->create();
        return $topics->getData();
    }
}
