<?php
declare(strict_types=1);

namespace Sway\Checkout\CustomerData;

use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\Address\CustomerAddressDataProvider;
use Magento\Customer\Model\SessionFactory;

/**
 * Class Sway\Checkout\CustomerData\CustomerAddresses
 */
class CustomerAddresses implements \Magento\Customer\CustomerData\SectionSourceInterface
{
    /**
     * @var \Magento\Customer\Model\Address\CustomerAddressDataProvider
     */
    private $customerAddressDataProvider;

    /**
     * @var CustomerRepositoryInterface
     */
    private $customerRepository;

    /**
     * @var SessionFactory
     */
    private $sessionFactory;

    /**
     * @param SessionFactory $sessionFactory
     * @param CustomerRepositoryInterface $customerRepository
     * @param CustomerAddressDataProvider $customerAddressDataProvider
     */
    public function __construct(
        \Magento\Customer\Model\SessionFactory $sessionFactory,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
        \Magento\Customer\Model\Address\CustomerAddressDataProvider $customerAddressDataProvider
    ) {
        $this->sessionFactory = $sessionFactory;
        $this->customerRepository = $customerRepository;
        $this->customerAddressDataProvider = $customerAddressDataProvider;
    }

    public function getSectionData()
    {
        $customer = $this->sessionFactory->create()->getCustomer();
        $response = [];
        if ($customer->getId()) {
            $customer = $this->customerRepository->getById($customer->getId());
            $response = $this->customerAddressDataProvider->getAddressDataByCustomer($customer);
        }

        return [
            'addresses' => $response
        ];
    }
}
