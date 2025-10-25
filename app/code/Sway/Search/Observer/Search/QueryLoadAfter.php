<?php
declare(strict_types=1);

namespace Sway\Search\Observer\Search;

use Magento\Customer\Model\SessionFactory;

class QueryLoadAfter implements \Magento\Framework\Event\ObserverInterface
{
    public $customerSession;
    public function __construct(
        SessionFactory $customerSession
    ) {
        $this->customerSession = $customerSession;
    }

    /**
     * Execute observer
     *
     * @param \Magento\Framework\Event\Observer $observer
     * @return void
     */
    public function execute(
        \Magento\Framework\Event\Observer $observer
    ) {
        $customerId = $this->getCustomer()->getId() ?? 0;
        $search = $observer->getData("search_query");
        $search->setCustomerId($customerId);
    }

    /**
     * @return mixed
     */
    public function getCustomer()
    {
        return $this->customerSession->create()->getCustomer();
    }
}
