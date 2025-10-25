<?php
declare(strict_types=1);

namespace Sway\TicketForm\Block\Customer\Sales\Order;

use Magento\Customer\Helper\Session\CurrentCustomer;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\Template;
use Sway\TicketForm\Model\ResourceModel\TicketForm\CollectionFactory as TicketCollectionFactory;
use Sway\TicketForm\Model\ResourceModel\Topic\CollectionFactory as TopicCollectionFactory;

class View extends \Magento\Framework\View\Element\Template
{
    /**
     * @var CurrentCustomer
     */
    protected $currentCustomer;
    /**
     * @var TicketCollectionFactory
     */
    protected $ticketFormFactory;
    /**
     * @var Registry
     */
    protected $coreRegistry;

    /**
     * @param Template\Context $context
     * @param CurrentCustomer $currentCustomer
     * @param Registry $registry
     * @param TicketCollectionFactory $ticketCollectionFactory
     * @param TopicCollectionFactory $topicCollectionFactory
     * @param array $data
     */
    public function __construct(
        Template\Context            $context,
        CurrentCustomer             $currentCustomer,
        Registry $registry,
        TicketCollectionFactory     $ticketCollectionFactory,
        TopicCollectionFactory      $topicCollectionFactory,
        array                       $data = []
    )
    {
        parent::__construct($context, $data);
        $this->currentCustomer = $currentCustomer;
        $this->coreRegistry = $registry;
        $this->ticketFormFactory = $ticketCollectionFactory;
        $this->topicFactory = $topicCollectionFactory;
    }

    public function getTicketCollection()
    {
        $orderId = $this->getOrder()->getId();
        $customerId = $this->currentCustomer->getCustomerId();
        //collection get data Ticket
        $tickerCollection = $this->ticketFormFactory->create();
        $tickerCollection->addFieldToFilter('customer_id', $customerId);
        $tickerCollection->addFieldToFilter("order_id",$orderId);

        return $tickerCollection;
    }

    /**
     * @return mixed|null
     */
    public function getOrder()
    {
        return $this->coreRegistry->registry('current_order');
    }

    /**
     * @return array|null
     */
    public function getTopicCollection()
    {
        $topics = $this->topicFactory->create();
        return $topics->getData();
    }

    public function getTicketFormCollection()
    {
        return $this->ticketFormFactory->create()->addFieldToFilter('customer_id', $this->currentCustomer->getCustomerId())->getData();
    }


}
