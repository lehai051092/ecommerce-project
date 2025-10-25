<?php
declare(strict_types=1);

namespace Sway\Marketplace\Observer;

use Magento\Backend\Model\Auth\Session;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\CustomerRegistry;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

class AdminhtmlCustomerSaveAfterObserver implements ObserverInterface
{
    /**
     * @var CustomerRegistry
     */
    private $customerRegistry;

    /**
     * @var EncryptorInterface
     */
    private $encryptor;

    /**
     * @var CustomerRepositoryInterface
     */
    private $customerRepository;

    /**
     * @var Session
     */
    private $authSession;

    /**
     * AdminhtmlCustomerSaveAfterObserver constructor.
     * @param CustomerRegistry $customerRegistry
     * @param EncryptorInterface $encryptor
     * @param CustomerRepositoryInterface $customerRepository
     * @param Session $authSession
     */
    public function __construct(
        CustomerRegistry $customerRegistry,
        EncryptorInterface $encryptor,
        CustomerRepositoryInterface $customerRepository,
        Session $authSession
    ) {
        $this->customerRegistry = $customerRegistry;
        $this->encryptor = $encryptor;
        $this->customerRepository = $customerRepository;
        $this->authSession = $authSession;
    }

    /**
     * @throws NoSuchEntityException
     * @throws LocalizedException
     * @throws \Exception
     */
    public function execute(Observer $observer)
    {
        $customer = $observer->getCustomer();
        $admin = $this->authSession->getUser();
        $postData = $observer->getRequest()->getPostValue();
        $password = $postData['password'] ?? null;
        $cfPassword = $postData['confirm_password'] ?? null;
        $customerId = $customer->getId();

        $customer = $this->customerRepository->getById($customerId);
        if ($customer) {
            $agencyAttr = $customer->getCustomAttribute('agency_id');
            $agencyId = $agencyAttr ? $agencyAttr->getValue() : null;
            if ($admin->getRole()->getRoleName() !== 'SYSTEM  ADMIN' && !$agencyId) {
                $customer->setCustomAttribute('agency_id', $admin->getId());
            }
            if ($password && $cfPassword && $password === $cfPassword) {
                $newPasswordHash = $this->encryptor->getHash($password, true);
                $customerSecure = $this->customerRegistry->retrieveSecureData($customerId);
                $customerSecure->setPasswordHash($newPasswordHash);
            }

            $this->customerRepository->save($customer);
        }
    }
}
