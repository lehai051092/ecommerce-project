<?php
declare(strict_types=1);

namespace Sway\Marketplace\Observer\Backend;

use Magento\Backend\Model\Auth\Session;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Class Sway\Marketplace\Observer\Backend\MpApproveSeller
 */
class MpApproveSeller implements ObserverInterface
{
    /**
     * @var \Magento\Backend\Model\Auth\Session
     */
    private $adminSession;

    /**
     * @var \Magento\Customer\Api\CustomerRepositoryInterface
     */
    private $customerRepository;

    /**
     * @param Session $adminSession
     * @param CustomerRepositoryInterface $customerRepository
     */
    public function __construct(
        \Magento\Backend\Model\Auth\Session $adminSession,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository
    ) {
        $this->adminSession = $adminSession;
        $this->customerRepository = $customerRepository;
    }

    /**
     * @param  Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        /** @var \Magento\Customer\Model\Backend\Customer $seller */
        $seller = $observer->getEvent()->getSeller();
        if (!$seller || !$seller->getId()) {
            return;
        }
        $admin = $this->adminSession->getUser();
        $customer = $this->customerRepository->getById($seller->getId());
        $agencyAttr = $customer->getCustomAttribute('agency_id');
        $agencyId = $agencyAttr ? $agencyAttr->getValue() : null;
        if (!$agencyId) {
            $customer->setCustomAttribute('agency_id', $admin->getId());
            $this->customerRepository->save($customer);
        }
    }
}
