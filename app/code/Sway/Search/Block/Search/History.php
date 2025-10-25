<?php
declare(strict_types=1);

namespace Sway\Search\Block\Search;

use Magento\Customer\Model\SessionFactory;
use Magento\Framework\View\Element\Template;

class History extends Template
{
    /**
     * @var SessionFactory
     */
    public SessionFactory $customerSession;

    /**
     * @param Template\Context $context
     * @param SessionFactory $customerSession
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        SessionFactory   $customerSession,
        array            $data = []
    ) {
        parent::__construct($context, $data);
        $this->customerSession = $customerSession;
    }
    /**
     * @return mixed
     */
    public function getCustomer()
    {
        return $this->customerSession->create()->getCustomer();
    }
    public function customerLoggedIn(){
        return (bool)$this->getCustomer()->getId();
    }
}
